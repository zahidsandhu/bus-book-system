<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

class TimetableRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'departure' => 'required',
            'destination' => 'required',
        ];
    }

    public function messages(): array
    {
        return [
            'departure.required' => 'Departure field is required.',
            'destination.required' => 'Destination field is required.',
        ];
    }
}
