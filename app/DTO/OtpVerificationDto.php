<?php

namespace App\DTO;

class OtpVerificationDto
{
    public function __construct(
        public readonly string $email,
        public readonly string $otp,
        public readonly string $type = 'forgot_password',
        public readonly ?string $ipAddress = null,
        public readonly ?string $userAgent = null
    ) {}

    public static function fromRequest(array $data, ?string $ipAddress = null, ?string $userAgent = null): self
    {
        return new self(
            email: $data['email'],
            otp: $data['otp'],
            type: $data['type'] ?? 'forgot_password',
            ipAddress: $ipAddress,
            userAgent: $userAgent
        );
    }
}