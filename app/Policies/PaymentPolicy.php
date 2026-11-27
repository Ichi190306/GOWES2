<?php

namespace App\Policies;

use App\Models\Payment;
use App\Models\User;

class PaymentPolicy
{
    public function viewProof(User $user, Payment $payment): bool
    {
        return $user->isAdmin() || $payment->booking?->customer_id === $user->id;
    }
}
