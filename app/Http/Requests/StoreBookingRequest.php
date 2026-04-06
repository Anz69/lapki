<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreBookingRequest extends FormRequest
{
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
            'start_at' => ['required', 'date'],
            'nail_shape' => ['required', 'string', 'max:100'],
            'design_type' => ['required', 'string', 'max:100'],
            'design_description' => ['nullable', 'string', 'max:2000'],
            'contact_name' => ['required', 'string', 'max:100'],
            'contact_phone' => ['required', 'string', 'max:30'],
            'contact_telegram' => ['nullable', 'string', 'max:100'],
            'comment' => ['nullable', 'string', 'max:1000'],
            'design_photos' => ['nullable', 'array', 'max:5'],
            'design_photos.*' => ['image', 'max:4096'],
        ];
    }
}
