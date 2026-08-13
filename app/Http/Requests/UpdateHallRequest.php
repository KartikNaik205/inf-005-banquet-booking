<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateHallRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],

            'description' => ['nullable', 'string'],

            'capacity' => ['required', 'integer', 'min:1'],

            'area' => ['nullable', 'numeric', 'min:0'],

            'floor' => ['nullable', 'string', 'max:100'],

            'hall_type' => ['nullable', 'string', 'max:100'],

            'price_per_day' => ['required', 'numeric', 'min:0'],

            'status' => [
                'required',
                'in:available,maintenance,inactive',
            ],

            'amenities' => ['nullable', 'string'],

            'address' => ['nullable', 'string'],

            'notes' => ['nullable', 'string'],
        ];
    }
}
