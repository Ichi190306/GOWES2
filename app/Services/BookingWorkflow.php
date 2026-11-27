<?php

namespace App\Services;

use App\Models\BikeUnit;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use RuntimeException;

class BookingWorkflow
{
    public function __construct(private readonly BookingService $bookings) {}

    public function submitProof(Booking $booking, User $customer, UploadedFile $proof): Booking
    {
        if (blank(config('gowes.payment_instructions'))) {
            throw ValidationException::withMessages([
                'proof' => 'Payment instructions are not configured. Contact GOWES Admin before submitting proof.',
            ]);
        }

        $path = $proof->store('payment-proofs/'.$booking->id, 'local');
        if (! is_string($path)) {
            throw new RuntimeException('Payment proof could not be stored.');
        }

        $saved = false;
        try {
            $result = DB::transaction(function () use ($booking, $customer, $path) {
                $this->lockUnitFor($booking->id);
                $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
                $payment = Payment::query()->where('booking_id', $current->id)->lockForUpdate()->firstOrFail();

                if ($current->customer_id !== $customer->id) {
                    abort(403);
                }

                if (
                    $current->status !== Booking::STATUS_PENDING_PAYMENT
                    || $current->payment_expires_at->lessThanOrEqualTo(now())
                    || ! in_array($payment->status, [Payment::STATUS_UNPAID, Payment::STATUS_REJECTED], true)
                ) {
                    throw ValidationException::withMessages([
                        'proof' => 'This booking is no longer accepting payment proof.',
                    ]);
                }

                $from = $payment->status;
                $payment->status = Payment::STATUS_SUBMITTED;
                $payment->proof_path = $path;
                $payment->submitted_at = now();
                $payment->save();
                $this->bookings->recordPaymentStatus(
                    $payment,
                    $from,
                    Payment::STATUS_SUBMITTED,
                    $customer->id,
                    'Payment proof submitted.',
                    $path
                );

                return $current->load(['payment', 'bikeUnit']);
            }, attempts: 3);
            $saved = true;

            return $result;
        } finally {
            if (! $saved && ! Storage::disk('local')->delete($path)) {
                Log::warning('Unable to remove a failed payment proof upload.', ['path' => $path]);
            }
        }
    }

    public function verify(Booking $booking, User $admin, string $reason): string
    {
        return DB::transaction(function () use ($booking, $admin, $reason) {
            $this->lockUnitFor($booking->id);
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $payment = Payment::query()->where('booking_id', $current->id)->lockForUpdate()->firstOrFail();

            if ($current->status !== Booking::STATUS_PENDING_PAYMENT) {
                throw ValidationException::withMessages(['payment' => 'Only pending bookings can be reviewed.']);
            }

            if ($current->payment_expires_at->lessThanOrEqualTo(now())) {
                $this->expireLocked($current, $payment);

                return 'expired';
            }

            if ($payment->status !== Payment::STATUS_SUBMITTED || ! $payment->proof_path) {
                throw ValidationException::withMessages(['payment' => 'A submitted payment proof is required.']);
            }

            $payment->status = Payment::STATUS_VERIFIED;
            $payment->save();
            $this->bookings->recordPaymentStatus(
                $payment,
                Payment::STATUS_SUBMITTED,
                Payment::STATUS_VERIFIED,
                $admin->id,
                $reason,
                $payment->proof_path
            );

            $current->status = Booking::STATUS_CONFIRMED;
            $current->save();
            $this->bookings->recordBookingStatus(
                $current,
                Booking::STATUS_PENDING_PAYMENT,
                Booking::STATUS_CONFIRMED,
                $admin->id,
                $reason
            );

            return 'verified';
        }, attempts: 3);
    }

    public function reject(Booking $booking, User $admin, string $reason): string
    {
        return DB::transaction(function () use ($booking, $admin, $reason) {
            $this->lockUnitFor($booking->id);
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $payment = Payment::query()->where('booking_id', $current->id)->lockForUpdate()->firstOrFail();

            if ($current->status !== Booking::STATUS_PENDING_PAYMENT) {
                throw ValidationException::withMessages(['payment' => 'Only pending bookings can be reviewed.']);
            }

            if ($current->payment_expires_at->lessThanOrEqualTo(now())) {
                $this->expireLocked($current, $payment);

                return 'expired';
            }

            if ($payment->status !== Payment::STATUS_SUBMITTED || ! $payment->proof_path) {
                throw ValidationException::withMessages(['payment' => 'A submitted payment proof is required.']);
            }

            $oldPath = $payment->proof_path;
            $payment->status = Payment::STATUS_REJECTED;
            $payment->save();
            $this->bookings->recordPaymentStatus(
                $payment,
                Payment::STATUS_SUBMITTED,
                Payment::STATUS_REJECTED,
                $admin->id,
                $reason,
                $oldPath
            );

            return 'rejected';
        }, attempts: 3);
    }

    public function cancel(Booking $booking, User $actor, string $reason, bool $administrative = false): string
    {
        return DB::transaction(function () use ($booking, $actor, $reason, $administrative) {
            $this->lockUnitFor($booking->id);
            $current = Booking::query()->lockForUpdate()->findOrFail($booking->id);
            $payment = Payment::query()->where('booking_id', $current->id)->lockForUpdate()->firstOrFail();

            if ($current->customer_id !== $actor->id && ! ($administrative && $actor->isAdmin())) {
                abort(403);
            }

            if ($current->status === Booking::STATUS_PENDING_PAYMENT
                && $current->payment_expires_at->lessThanOrEqualTo(now())) {
                $this->expireLocked($current, $payment);

                return 'expired';
            }

            $allowed = $current->status === Booking::STATUS_PENDING_PAYMENT
                || ($administrative && $current->status === Booking::STATUS_CONFIRMED);
            if (! $allowed) {
                throw ValidationException::withMessages(['booking' => 'This booking cannot be cancelled.']);
            }

            if ($payment->status !== Payment::STATUS_VERIFIED && $payment->status !== Payment::STATUS_EXPIRED) {
                $fromPayment = $payment->status;
                $payment->status = Payment::STATUS_EXPIRED;
                $payment->save();
                $this->bookings->recordPaymentStatus(
                    $payment,
                    $fromPayment,
                    Payment::STATUS_EXPIRED,
                    $actor->id,
                    'Payment closed because the booking was cancelled.',
                    $payment->proof_path
                );
            }

            $from = $current->status;
            $current->status = Booking::STATUS_CANCELLED;
            $current->save();
            $this->bookings->recordBookingStatus($current, $from, Booking::STATUS_CANCELLED, $actor->id, $reason);

            return 'cancelled';
        }, attempts: 3);
    }

    public function expireBooking(int $bookingId): bool
    {
        $bookingReference = Booking::query()->select(['id', 'bike_unit_id'])->find($bookingId);
        if (! $bookingReference) {
            return false;
        }

        return DB::transaction(function () use ($bookingReference) {
            BikeUnit::query()->whereKey($bookingReference->bike_unit_id)->lockForUpdate()->first();
            $booking = Booking::query()->lockForUpdate()->find($bookingReference->id);
            if (! $booking || $booking->status !== Booking::STATUS_PENDING_PAYMENT
                || $booking->payment_expires_at->isFuture()) {
                return false;
            }

            $payment = Payment::query()->where('booking_id', $booking->id)->lockForUpdate()->first();
            if (! $payment) {
                throw new RuntimeException('Booking has no associated payment record.');
            }

            $this->expireLocked($booking, $payment);

            return true;
        }, attempts: 3);
    }

    public function expireOverdue(?int $customerId = null): int
    {
        $query = Booking::query()
            ->where('status', Booking::STATUS_PENDING_PAYMENT)
            ->where('payment_expires_at', '<=', now())
            ->select('id')
            ->orderBy('id');

        if ($customerId !== null) {
            $query->where('customer_id', $customerId);
        }

        $expired = 0;
        $query->chunkById(100, function ($bookings) use (&$expired) {
            foreach ($bookings as $booking) {
                $expired += (int) $this->expireBooking($booking->id);
            }
        });

        return $expired;
    }

    private function expireLocked(Booking $booking, Payment $payment): void
    {
        $booking->status = Booking::STATUS_EXPIRED;
        $booking->save();
        $this->bookings->recordBookingStatus(
            $booking,
            Booking::STATUS_PENDING_PAYMENT,
            Booking::STATUS_EXPIRED,
            null,
            'Payment hold expired.'
        );

        if ($payment->status !== Payment::STATUS_EXPIRED && $payment->status !== Payment::STATUS_VERIFIED) {
            $from = $payment->status;
            $payment->status = Payment::STATUS_EXPIRED;
            $payment->save();
            $this->bookings->recordPaymentStatus(
                $payment,
                $from,
                Payment::STATUS_EXPIRED,
                null,
                'Payment hold expired.',
                $payment->proof_path
            );
        }
    }

    private function lockUnitFor(int $bookingId): void
    {
        $unitId = Booking::query()->whereKey($bookingId)->value('bike_unit_id');
        if (! $unitId) {
            abort(404);
        }

        BikeUnit::query()->whereKey($unitId)->lockForUpdate()->firstOrFail();
    }
}
