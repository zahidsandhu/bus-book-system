<?php

namespace App\Http\Requests\Web;

use Illuminate\Foundation\Http\FormRequest;

class VerifyOtpRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email' => [
                'required',
                'email:rfc',
                'max:255'
            ],
            'otp' => [
                'required',
                'string',
                'size:6',
                'regex:/^\d{6}$/'
            ],
            'type' => [
                'sometimes',
                'string',
                'in:forgot_password,email_verification'
            ]
        ];
    }

    public function messages(): array
    {
        return [
            'email.required' => 'Email address is required',
            'email.email' => 'Please provide a valid email address',
            'otp.required' => 'OTP is required',
            'otp.size' => 'OTP must be exactly 6 digits',
            'otp.regex' => 'OTP must contain only numbers'
        ];
    }
}
