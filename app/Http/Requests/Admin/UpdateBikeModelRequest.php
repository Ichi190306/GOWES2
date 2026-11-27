<?php

namespace App\Http\Requests\Admin;

use App\Models\BikeModel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateBikeModelRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    public function rules(): array
    {
        /** @var BikeModel $bikeModel */
        $bikeModel = $this->route('bikeModel');
        $category = Rule::exists('bike_categories', 'id');

        if ($this->input('status', $bikeModel->status) === 'active') {
            $category->where('status', 'active');
        }

        return [
            'category_id' => ['required', 'integer', $category],
            'brand' => ['required', 'string', 'max:100'],
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('bike_models', 'name')
                    ->where(fn ($query) => $query
                        ->where('category_id', $this->input('category_id'))
                        ->where('brand', $this->input('brand')))
                    ->ignore($bikeModel),
            ],
            'description' => ['nullable', 'string', 'max:5000'],
            'status' => ['required', Rule::in(['active', 'inactive'])],
            'image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:2048'],
            'remove_image' => ['nullable', 'boolean'],
        ];
    }
}
