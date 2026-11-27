<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Http\Requests\Customer\BookingQuoteRequest;
use App\Http\Requests\Customer\StoreBookingRequest;
use App\Http\Requests\Customer\StorePaymentProofRequest;
use App\Models\BikeModel;
use App\Models\Booking;
use App\Models\Payment;
use App\Services\BookingService;
use App\Services\BookingWorkflow;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function create(string $bikeModel, BookingService $bookings): View
    {
        $bikeModel = BikeModel::query()
            ->activeCatalog()
            ->with('category')
            ->where('slug', $bikeModel)
            ->firstOrFail();

        return view('bookings.create', [
            'bikeModel' => $bikeModel,
            'submissionToken' => (string) Str::uuid(),
            'minimumPickup' => now(config('gowes.booking_timezone'))->addMinutes(1)->format('Y-m-d\TH:i'),
            'qrisAvailable' => $bookings->hasQrisAsset(),
        ]);
    }

    public function quote(BookingQuoteRequest $request, BookingService $bookings): View
    {
        $validated = $request->validated();
        $bikeModel = BikeModel::query()
            ->activeCatalog()
            ->with('category')
            ->where('slug', $validated['bike_model'])
            ->firstOrFail();
        $quote = $bookings->quote(
            $validated['bike_model'],
            $validated['pickup_at'],
            (int) $validated['duration_hours']
        );

        return view('bookings.review', [
            'bikeModel' => $bikeModel,
            'quote' => $quote,
            'pickupInput' => $validated['pickup_at'],
            'durationHours' => (int) $validated['duration_hours'],
            'submissionToken' => $validated['submission_token'],
            'qrisAvailable' => $bookings->hasQrisAsset(),
        ]);
    }

    public function store(StoreBookingRequest $request, BookingService $bookings): RedirectResponse
    {
        $validated = $request->validated();
        $booking = $bookings->create(
            $request->user(),
            $validated['bike_model'],
            $validated['pickup_at'],
            (int) $validated['duration_hours'],
            $validated['submission_token']
        );

        return redirect()->route('bookings.show', $booking)
            ->with('success', 'Pemesanan berhasil dibuat. Selesaikan pembayaran sebelum batas waktu.');
    }

    public function index(Request $request, BookingWorkflow $workflow): View
    {
        $workflow->expireOverdue($request->user()->id);
        $bookings = Booking::query()
            ->with(['payment'])
            ->where('customer_id', $request->user()->id)
            ->latest()
            ->paginate(10);

        return view('bookings.index', compact('bookings'));
    }

    public function show(Booking $booking, BookingWorkflow $workflow, BookingService $bookings): View
    {
        $this->authorize('view', $booking);
        $workflow->expireBooking($booking->id);
        $booking->refresh();
        $booking->load(['payment.statusHistories.actor', 'statusHistories.actor']);
        $canShowPaymentDetails = $booking->status === Booking::STATUS_PENDING_PAYMENT
            && in_array($booking->payment->status, [Payment::STATUS_UNPAID, Payment::STATUS_REJECTED], true);
        $qrisImageUrl = $canShowPaymentDetails && $booking->payment->method === 'qris'
            ? $bookings->qrisImageUrl()
            : null;
        $paymentInstructions = $canShowPaymentDetails && $booking->payment->method === 'bank_transfer'
            ? config('gowes.payment_instructions')
            : null;

        return view('bookings.show', [
            'booking' => $booking,
            'qrisImageUrl' => $qrisImageUrl,
            'paymentInstructions' => $paymentInstructions,
            'paymentReady' => $qrisImageUrl !== null || filled($paymentInstructions),
            'serverNowEpoch' => now()->utc()->timestamp,
        ]);
    }

    public function cancel(Booking $booking, Request $request, BookingWorkflow $workflow): RedirectResponse
    {
        $this->authorize('cancel', $booking);
        $result = $workflow->cancel(
            $booking,
            $request->user(),
            'Customer cancelled the pending booking.'
        );

        return redirect()->route('bookings.show', $booking)
            ->with($result === 'expired' ? 'warning' : 'success', $result === 'expired'
                ? 'Batas pembayaran telah lewat; pemesanan kedaluwarsa.'
                : 'Pemesanan dibatalkan.');
    }

    public function submitProof(
        StorePaymentProofRequest $request,
        Booking $booking,
        BookingWorkflow $workflow
    ): RedirectResponse {
        $this->authorize('view', $booking);
        $workflow->submitProof($booking, $request->user(), $request->file('proof'));

        return redirect()->route('bookings.show', $booking)
            ->with('gowes_toast', [
                'type' => 'success',
                'title' => 'Bukti pembayaran berhasil dikirim!',
                'message' => 'Terima kasih, Goweser! Bukti pembayaranmu sudah kami terima. Sekarang tinggal menunggu konfirmasi Admin. Tak sabar mengayuh, membakar lemak, dan menciptakan kenangan baru! 🚴',
            ]);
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

    private function proofDownloadName(string $path): string
    {
        $extension = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        if (! in_array($extension, ['jpg', 'jpeg', 'png', 'webp', 'pdf'], true)) {
            $extension = 'bin';
        }

        return 'payment-proof.'.$extension;
    }
}
