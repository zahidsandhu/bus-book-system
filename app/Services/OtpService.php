<?php

namespace App\Services;

use App\Interfaces\OtpServiceInterface;
use App\DTO\OtpRequestDto;
use App\DTO\OtpVerificationDto;
use App\Jobs\SendOtpEmailJob;
use App\Models\Otp;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class OtpService implements OtpServiceInterface
{
    private const OTP_LENGTH = 6;
    private const OTP_EXPIRY_MINUTES = 5;
    private const RESEND_COOLDOWN_SECONDS = 120;

    /**
     * Generate a secure 6-digit OTP
     */
    public function generateOtp(): string
    {
        return str_pad(
            string: (string) random_int(100000, 999999), 
            length: self::OTP_LENGTH, 
            pad_string: '0', 
            pad_type: STR_PAD_LEFT
        );
    }

    /**
     * Send OTP to user's email
     */
    public function sendOtp(OtpRequestDto $dto): array
    {
        try {
            // Find user by email
            $user = User::where('email', $dto->email)->first();
            
            if (!$user) {
                return [
                    'success' => false,
                    'message' => 'User not found with this email address',
                    'code' => 'USER_NOT_FOUND'
                ];
            }

            // Check resend cooldown
            
            if (!$this->canResendOtp($dto->email, $dto->type)) {
                return [
                    'success' => false,
                    'message' => 'Please wait ' . self::RESEND_COOLDOWN_SECONDS . ' seconds before requesting another OTP',
                    'code' => 'RESEND_COOLDOWN'
                ];
            }

            $otp = $this->generateOtp();
            $expiresAt = Carbon::now()->addMinutes(self::OTP_EXPIRY_MINUTES);

            // Create OTP record (Observer will clean old ones)
            $otpRecord = Otp::create([
                'user_id' => $user->id,
                'email' => $dto->email,
                'type' => $dto->type,
                'otp' => $otp,
                'old_password_hash' => $user->password, // Store old password
                'expires_at' => $expiresAt,
                'ip_address' => $dto->ipAddress,
                'user_agent' => $dto->userAgent,
            ]);

            // Dispatch job to send email
            SendOtpEmailJob::dispatch($otpRecord->id, $dto->email, $otp);

            Log::info('OTP Service: OTP generation successful', [
                'user_id' => $user->id,
                'email' => $dto->email,
                'type' => $dto->type,
                'otp_id' => $otpRecord->id
            ]);

            return [
                'success' => true,
                'message' => 'OTP has been sent to your email address',
                'expires_at' => $expiresAt->format('Y-m-d H:i:s'),
                'expires_in_seconds' => self::OTP_EXPIRY_MINUTES * 60
            ];

        } catch (\Exception $e) {
            Log::error('OTP Service: Failed to send OTP', [
                'email' => $dto->email,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'message' => 'Failed to send OTP. Please try again.',
                'code' => 'SEND_FAILED'
            ];
        }
    }

    /**
     * Verify OTP
     */
    public function verifyOtp(OtpVerificationDto $dto): array
    {
        try {
            $otpRecord = Otp::forEmail($dto->email)
                           ->forType($dto->type)
                           ->where('otp', $dto->otp)
                           ->valid()
                           ->first();

            if (!$otpRecord) {
                Log::warning('OTP Service: Invalid OTP attempt', [
                    'email' => $dto->email,
                    'otp' => $dto->otp,
                    'ip_address' => $dto->ipAddress
                ]);

                return [
                    'success' => false,
                    'message' => 'Invalid or expired OTP',
                    'code' => 'INVALID_OTP'
                ];
            }

            // Mark OTP as used
            $otpRecord->markAsUsed($dto->ipAddress, $dto->userAgent);

            Log::info('OTP Service: OTP verification successful', [
                'user_id' => $otpRecord->user_id,
                'email' => $dto->email,
                'otp_id' => $otpRecord->id
            ]);

            return [
                'success' => true,
                'message' => 'OTP verified successfully',
                'user_id' => $otpRecord->user_id,
                'old_password_hash' => $otpRecord->old_password_hash
            ];

        } catch (\Exception $e) {
            Log::error('OTP Service: OTP verification failed', [
                'email' => $dto->email,
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'message' => 'OTP verification failed. Please try again.',
                'code' => 'VERIFICATION_FAILED'
            ];
        }
    }

    /**
     * Check if user can request new OTP (cooldown check)
     */
    public function canResendOtp(string $email, string $type = 'forgot_password'): bool
    {
        $lastOtp = Otp::forEmail($email)
                     ->forType($type)
                     ->latest()
                     ->first();

        if (!$lastOtp) {
            return true;
        }

        return $lastOtp->created_at->addSeconds(self::RESEND_COOLDOWN_SECONDS)->isPast();
    }

    /**
     * Cleanup expired OTPs (can be called via scheduled command)
     */
    public function cleanupExpiredOtps(): int
    {
        $deletedCount = Otp::where('expires_at', '<', now())->delete();
        
        Log::info('OTP Service: Cleaned up expired OTPs', [
            'deleted_count' => $deletedCount
        ]);

        return $deletedCount;
    }
}