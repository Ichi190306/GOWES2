<?php

namespace App\Services;

use App\Models\BikeModel;
use App\Models\Booking;
use App\Models\BookingStatusHistory;
use App\Models\Payment;
use App\Models\PaymentStatusHistory;
use App\Models\User;
use Carbon\CarbonImmutable;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private readonly BookingPricing $pricing,
        private readonly BookingAvailability $availability
    ) {}

    public function create(
        User $customer,
        string $bikeModelSlug,
        string $pickupInput,
        int $durationHours,
        string $submissionToken
    ): Booking {
        $existing = Booking::query()
            ->with(['payment', 'bikeUnit'])
            ->where('submission_token', $submissionToken)
            ->first();

        if ($existing) {
            return $this->assertSubmissionOwner($existing, $customer);
        }

        if (! $this->hasQrisAsset()) {
            throw ValidationException::withMessages([
                'confirm' => 'Pemesanan baru belum dapat dibuat karena QRIS resmi GOWES belum tersedia.',
            ])->redirectTo(route('bookings.create', $bikeModelSlug));
        }

        $pickupLocal = CarbonImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $pickupInput,
            config('gowes.booking_timezone')
        );
        if (! $pickupLocal || $pickupLocal->lessThanOrEqualTo(now(config('gowes.booking_timezone')))) {
            throw ValidationException::withMessages([
                'pickup_at' => 'Waktu pengambilan harus berada di masa depan.',
            ])->redirectTo(route('bookings.create', $bikeModelSlug));
        }

        $pickupAt = $pickupLocal->utc();
        $dueAt = $pickupAt->addHours($durationHours);

        try {
            return DB::transaction(function () use (
                $customer,
                $bikeModelSlug,
                $pickupAt,
                $dueAt,
                $durationHours,
                $submissionToken
            ) {
                $bikeModel = BikeModel::query()
                    ->activeCatalog()
                    ->where('slug', $bikeModelSlug)
                    ->first();

                if (! $bikeModel) {
                    throw ValidationException::withMessages([
                        'bike_model' => 'Model sepeda ini sedang tidak tersedia untuk dipesan.',
                    ])->redirectTo(route('bookings.create', $bikeModelSlug));
                }

                $quote = $this->pricing->quote($durationHours, lockRates: true);
                $unit = $this->availability->lockAvailableUnit($bikeModel, $pickupAt, $dueAt);
                $createdAt = now('UTC');
                $paymentExpiresAt = $createdAt->copy()->addMinutes((int) config('gowes.booking_hold_minutes'));

                $booking = new Booking;
                $booking->public_reference = (string) Str::ulid();
                $booking->submission_token = $submissionToken;
                $booking->customer_id = $customer->id;
                $booking->bike_unit_id = $unit->id;
                $booking->bike_brand_snapshot = $bikeModel->brand;
                $booking->bike_model_snapshot = $bikeModel->name;
                $booking->bike_category_snapshot = $bikeModel->category->name;
                $booking->pickup_at = $pickupAt;
                $booking->due_at = $dueAt;
                $booking->duration_hours = $quote['duration_hours'];
                $booking->rate_snapshot = $quote['snapshot'];
                $booking->total_amount = number_format($quote['total_amount'], 2, '.', '');
                $booking->created_at = $createdAt;
                $booking->payment_expires_at = $paymentExpiresAt;
                $booking->status = Booking::STATUS_PENDING_PAYMENT;
                $booking->save();

                $payment = new Payment;
                $payment->booking_id = $booking->id;
                $payment->method = 'qris';
                $payment->status = Payment::STATUS_UNPAID;
                $payment->save();

                $this->recordBookingStatus($booking, null, Booking::STATUS_PENDING_PAYMENT, $customer->id);
                $this->recordPaymentStatus($payment, null, Payment::STATUS_UNPAID, null, 'Data pembayaran dibuat.');

                return $booking->load(['payment', 'bikeUnit']);
            }, attempts: 3);
        } catch (QueryException $exception) {
            $duplicate = Booking::query()
                ->with(['payment', 'bikeUnit'])
                ->where('submission_token', $submissionToken)
                ->first();

            if ($duplicate) {
                return $this->assertSubmissionOwner($duplicate, $customer);
            }

            throw $exception;
        }
    }

    public function quote(string $bikeModelSlug, string $pickupInput, int $durationHours): array
    {
        $pickupLocal = CarbonImmutable::createFromFormat(
            '!Y-m-d\TH:i',
            $pickupInput,
            config('gowes.booking_timezone')
        );
        if (! $pickupLocal || $pickupLocal->lessThanOrEqualTo(now(config('gowes.booking_timezone')))) {
            throw ValidationException::withMessages([
                'pickup_at' => 'Waktu pengambilan harus berada di masa depan.',
            ])->redirectTo(route('bookings.create', $bikeModelSlug));
        }

        $bikeModel = BikeModel::query()->activeCatalog()->where('slug', $bikeModelSlug)->first();
        if (! $bikeModel) {
            throw ValidationException::withMessages([
                'bike_model' => 'Model sepeda ini sedang tidak tersedia untuk dipesan.',
            ])->redirectTo(route('bookings.create', $bikeModelSlug));
        }

        $start = $pickupLocal->utc();
        $end = $start->addHours($durationHours);
        $quote = $this->pricing->quote($durationHours);

        return $quote + [
            'available_units' => $this->availability->countAvailable($bikeModel, $start, $end),
            'pickup_at' => $pickupLocal,
            'due_at' => $pickupLocal->addHours($durationHours),
        ];
    }

    public function hasQrisAsset(): bool
    {
        return $this->qrisImageUrl() !== null;
    }

    public function qrisImageUrl(): ?string
    {
        $path = config('gowes.qris_image_path');

        if (! is_string($path) || $path === '') {
            return null;
        }

        $publicRoot = realpath(public_path());
        $publicFile = realpath(public_path($path));
        if (
            $publicRoot !== false
            && $publicFile !== false
            && is_file($publicFile)
            && str_starts_with($publicFile, rtrim($publicRoot, DIRECTORY_SEPARATOR).DIRECTORY_SEPARATOR)
        ) {
            return '/'.str_replace(DIRECTORY_SEPARATOR, '/', ltrim($path, '/\\'));
        }

        $publicDisk = Storage::disk('public');
        if ($publicDisk->exists($path)) {
            return '/storage/'.ltrim(str_replace(DIRECTORY_SEPARATOR, '/', $path), '/');
        }

        return null;
    }

    public function recordBookingStatus(
        Booking $booking,
        ?string $from,
        string $to,
        ?int $actorId,
        ?string $reason = null
    ): void {
        $history = new BookingStatusHistory;
        $history->booking_id = $booking->id;
        $history->from_status = $from;
        $history->to_status = $to;
        $history->actor_user_id = $actorId;
        $history->reason = $reason;
        $history->save();
    }

    public function recordPaymentStatus(
        Payment $payment,
        ?string $from,
        string $to,
        ?int $actorId,
        ?string $reason = null,
        ?string $proofPath = null
    ): void {
        $history = new PaymentStatusHistory;
        $history->payment_id = $payment->id;
        $history->from_status = $from;
        $history->to_status = $to;
        $history->actor_user_id = $actorId;
        $history->reason = $reason;
        $history->proof_path_snapshot = $proofPath;
        $history->save();
    }

    private function assertSubmissionOwner(Booking $booking, User $customer): Booking
    {
        if ($booking->customer_id !== $customer->id) {
            throw ValidationException::withMessages([
                'submission_token' => 'Token pemesanan ini tidak valid untuk akun tersebut.',
            ]);
        }

        return $booking;
    }
}
