<?php

namespace App\Http\Requests\Customer;

use App\Models\Booking;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class StorePaymentProofRequest extends FormRequest
{
    public function authorize(): bool
    {
        $booking = $this->route('booking');

        return $booking instanceof Booking
            && $this->user()?->isCustomer()
            && $booking->customer_id === $this->user()->id;
    }

    public function rules(): array
    {
        return [
            'proof' => ['required', File::types(['jpg', 'jpeg', 'png', 'webp', 'pdf'])->max(5120)],
        ];
    }
}
