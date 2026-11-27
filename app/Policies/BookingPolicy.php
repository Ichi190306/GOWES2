<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || $booking->customer_id === $user->id;
    }

    public function cancel(User $user, Booking $booking): bool
    {
        return $user->isAdmin() || (
            $user->isCustomer()
            && $booking->customer_id === $user->id
            && $booking->status === Booking::STATUS_PENDING_PAYMENT
        );
    }

    public function fulfill(User $user, Booking $booking): bool
    {
        return $user->isAdmin()
            && $booking->status === Booking::STATUS_CONFIRMED;
    }
}
