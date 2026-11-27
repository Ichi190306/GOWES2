<?php

namespace App\Notifications;

use App\Models\Booking;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Notifications\Notification;

class PaymentProofSubmitted extends Notification
{
    public function __construct(
        private readonly Booking $booking,
        private readonly User $customer,
        private readonly Payment $payment,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toDatabase(object $notifiable): array
    {
        return [
            'event' => 'payment_proof_submitted',
            'booking_id' => $this->booking->id,
            'booking_reference' => $this->booking->public_reference,
            'customer_name' => $this->customer->name,
            'amount' => (string) $this->booking->total_amount,
            'submitted_at' => $this->payment->submitted_at->toIso8601String(),
            'message' => 'Customer baru saja mengirim bukti pembayaran. Silakan periksa dan lakukan verifikasi.',
        ];
    }
}
