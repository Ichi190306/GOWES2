<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CancelBookingRequest;
use App\Http\Requests\Admin\ReviewPaymentRequest;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\PaymentStatusHistory;
use App\Services\BookingWorkflow;
use Carbon\CarbonImmutable;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(Request $request, BookingWorkflow $workflow): View
    {
        $workflow->expireOverdue();
        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'status' => ['nullable', 'in:pending_payment,confirmed,cancelled,expired,fulfilled'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
        ]);

        $query = Booking::query()
            ->with(['customer', 'payment'])
            ->when($filters['q'] ?? null, fn ($query, $search) => $query
                ->where(fn ($query) => $query
                    ->where('public_reference', 'like', "%{$search}%")
                    ->orWhereHas('customer', fn ($customer) => $customer
                        ->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%"))))
            ->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status))
            ->when($filters['from'] ?? null, fn ($query, $from) => $query->where(
                'pickup_at',
                '>=',
                CarbonImmutable::parse($from, config('gowes.booking_timezone'))->startOfDay()->utc()
            ))
            ->when($filters['to'] ?? null, fn ($query, $to) => $query->where(
                'pickup_at',
                '<',
                CarbonImmutable::parse($to, config('gowes.booking_timezone'))->addDay()->startOfDay()->utc()
            ));

        $bookings = $query->latest()->paginate(15)->withQueryString();

        return view('admin.bookings.index', compact('bookings', 'filters'));
    }

    public function show(Booking $booking, BookingWorkflow $workflow): View
    {
        $workflow->expireBooking($booking->id);
        $booking->refresh();
        $booking->load([
            'customer',
            'bikeUnit.bikeModel.category',
            'payment.statusHistories.actor',
            'statusHistories.actor',
        ]);

        return view('admin.bookings.show', compact('booking'));
    }

    public function verify(
        ReviewPaymentRequest $request,
        Booking $booking,
        BookingWorkflow $workflow
    ): RedirectResponse {
        $result = $workflow->verify($booking, $request->user(), $request->validated('reason'));

        return redirect()->route('admin.bookings.show', $booking)
            ->with($result === 'expired' ? 'warning' : 'success', $result === 'expired'
                ? 'Batas pembayaran terlewati; pemesanan telah kedaluwarsa.'
                : 'Pembayaran diverifikasi dan booking dikonfirmasi.');
    }

    public function reject(
        ReviewPaymentRequest $request,
        Booking $booking,
        BookingWorkflow $workflow
    ): RedirectResponse {
        $result = $workflow->reject($booking, $request->user(), $request->validated('reason'));

        return redirect()->route('admin.bookings.show', $booking)
            ->with($result === 'expired' ? 'warning' : 'success', match ($result) {
                'expired' => 'Batas pembayaran terlewati; pemesanan telah kedaluwarsa.',
                'rejected_expired' => 'Bukti ditolak dan pemesanan kedaluwarsa karena batas pembayaran telah lewat.',
                default => 'Pembayaran ditolak. Customer dapat mengirim ulang sebelum batas pembayaran.',
            });
    }

    public function cancel(
        CancelBookingRequest $request,
        Booking $booking,
        BookingWorkflow $workflow
    ): RedirectResponse {
        $this->authorize('cancel', $booking);
        $result = $workflow->cancel(
            $booking,
            $request->user(),
            $request->validated('reason'),
            administrative: true
        );

        return redirect()->route('admin.bookings.show', $booking)
            ->with($result === 'expired' ? 'warning' : 'success', $result === 'expired'
                ? 'Batas pembayaran terlewati; pemesanan telah kedaluwarsa.'
                : 'Pemesanan dibatalkan oleh Admin.');
    }

    public function fulfill(
        Booking $booking,
        BookingWorkflow $workflow,
        \Illuminate\Http\Request $request
    ): RedirectResponse {
        $this->authorize('fulfill', $booking);
        $validated = $request->validate([
            'reason' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        $result = $workflow->fulfill($booking, $request->user(), $validated['reason']);

        return redirect()->route('admin.bookings.show', $booking)
            ->with('success', $result === 'fulfilled'
                ? 'Pemesanan berhasil ditandai sebagai selesai.'
                : 'Terjadi kesalahan saat menyelesaikan pemesanan.');
    }

    public function downloadProof(Payment $payment)
    {
        $this->authorize('viewProof', $payment);

        if (! $payment->proof_path || ! Storage::disk('local')->exists($payment->proof_path)) {
            abort(404);
        }

        return Storage::disk('local')->download(
            $payment->proof_path,
            $this->proofDownloadName($payment->proof_path)
        );
    }

    public function downloadHistoryProof(PaymentStatusHistory $history)
    {
        if (! $history->proof_path_snapshot || ! Storage::disk('local')->exists($history->proof_path_snapshot)) {
            abort(404);
        }

        return Storage::disk('local')->download(
            $history->proof_path_snapshot,
            $this->proofDownloadName($history->proof_path_snapshot)
        );
    }

    private function proofDownloadName(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            $extension = 'bin';
        }

        return 'payment-proof-history.'.$extension;
    }
}
