<?php
namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BusRequest extends FormRequest
{
    public function authorize(): bool{
        return true; // Set permission logic if needed
    }

    public function rules(): array{
        $busId = $this->route('bus'); // or $this->bus if route model binding is used
        $id = base64_decode($busId,true);
        return [
            'bus_name' => ['required', 'string', 'max:255'],
            'bus_no'   => [
                'required',
                'string',
                'max:255',
                Rule::unique('buses', 'bus_no')->ignore($id),
            ],
            'uan_no'   => ['nullable', 'string', 'max:255'],
            'seats'    => ['required', 'integer', 'min:1'],
            'type'     => ['nullable', 'string', 'max:255'],
            
        ];
    }

    public function messages(): array{
        return [
            'bus_name.required' => 'Bus name is required.',
            'bus_no.required'   => 'Bus number is required.',
            'bus_no.unique'     => 'This bus number already exists.',
            'seats.required'    => 'Number of seats is required.',
            'seats.integer'     => 'Seats must be an integer.',
        ];
    }
}
