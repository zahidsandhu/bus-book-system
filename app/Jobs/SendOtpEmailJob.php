<?php

namespace App\Jobs;

use App\Mail\OtpMail;
use App\Models\Otp;
use Illuminate\Bus\Queueable;
// use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class SendOtpEmailJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;
    
    public $tries = 3; // Retry 3 times if failed
    public $timeout = 120; // Timeout after 30 seconds

    /**
     * Create a new job instance.
     */
    public function __construct(
        private readonly int $otpId,
        private readonly string $email,
        private readonly string $otp
    ) {}

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        try {
            // Verify OTP still exists and is valid
            $otpRecord = Otp::find($this->otpId);
            
            if (!$otpRecord || $otpRecord->isExpired()) {
                Log::warning('SendOtpEmailJob: OTP expired or not found', [
                    'otp_id' => $this->otpId,
                    'email' => $this->email
                ]);
                return;
            }

            // Send email
            Mail::to($this->email)->send(new OtpMail($this->otp, $otpRecord->user->username ?? 'Hi'));

            Log::info('SendOtpEmailJob: OTP email sent successfully', [
                'otp_id' => $this->otpId,
                'email' => $this->email
            ]);

        } catch (\Exception $e) {
            Log::error('SendOtpEmailJob: Failed to send OTP email', [
                'otp_id' => $this->otpId,
                'email' => $this->email,
                'error' => $e->getMessage()
            ]);

            // Re-throw to trigger retry mechanism
            throw $e;
        }
    }
    
    public function failed(\Throwable $exception): void
    {
        Log::error('SendOtpEmailJob: Job failed after all retries', [
            'otp_id' => $this->otpId,
            'email' => $this->email,
            'error' => $exception->getMessage()
        ]);

        // Optionally delete the OTP record if email sending completely failed
        Otp::find($this->otpId)?->delete();
    }
}
