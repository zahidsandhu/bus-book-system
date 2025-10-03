<?php

namespace App\DTO;

class PasswordResetDto
{
    public function __construct(
        public readonly string $resetToken,
        public readonly string $password,
        public readonly ?string $passwordConfirmation = null
    ) {}

    public static function fromRequest(array $data): self
    {
        return new self(
            resetToken: $data['reset_token'],
            password: $data['password'],
            passwordConfirmation: $data['password_confirmation'] ?? null
        );
    }
}