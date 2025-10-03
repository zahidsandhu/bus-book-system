<?php

namespace App\Interfaces;

use App\DTO\OtpRequestDto;
use App\DTO\OtpVerificationDto;

interface OtpServiceInterface
{
    public function generateOtp(): string;
    public function sendOtp(OtpRequestDto $dto): array;
    public function verifyOtp(OtpVerificationDto $dto): array;
    public function canResendOtp(string $email, string $type = 'forgot_password'): bool;
    public function cleanupExpiredOtps(): int;
}