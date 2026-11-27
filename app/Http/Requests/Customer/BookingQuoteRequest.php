<?php

namespace App\Http\Requests\Customer;

use Illuminate\Foundation\Http\FormRequest;

class BookingQuoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isCustomer() ?? false;
    }

    public function rules(): array
    {
        return [
            'bike_model' => ['required', 'string', 'exists:bike_models,slug'],
            'pickup_at' => ['required', 'date_format:Y-m-d\TH:i'],
            'duration_hours' => ['required', 'integer', 'between:4,24'],
            'submission_token' => ['required', 'uuid'],
        ];
    }
}
