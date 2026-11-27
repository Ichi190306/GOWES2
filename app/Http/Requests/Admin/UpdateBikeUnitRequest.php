<?php

namespace App\Http\Requests\Admin;

use App\Models\BikeUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBikeUnitRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        /** @var BikeUnit $bikeUnit */
        $bikeUnit = $this->route('bikeUnit');

        return [
            'bike_model_id' => ['required', 'integer', Rule::exists('bike_models', 'id')],
            'inventory_code' => [
                'required',
                'string',
                'max:50',
                Rule::unique('bike_units', 'inventory_code')->ignore($bikeUnit),
            ],
            'physical_condition' => ['required', Rule::in(['good', 'fair', 'poor'])],
            'status' => ['required', Rule::in(['available', 'maintenance', 'inactive'])],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
