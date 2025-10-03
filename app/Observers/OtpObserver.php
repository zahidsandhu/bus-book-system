<?php

namespace App\Observers;

use App\Models\Otp;
use Illuminate\Support\Facades\Log;

class OtpObserver
{
    public function creating(Otp $otp): void
    {
        // Delete previous unused OTPs for same email and type
        
        Otp::where('email', $otp->email)
           ->where('type', $otp->type)
           ->where('is_used', false)
           ->delete();

        Log::info('OTP Observer: Cleaned old OTPs', [
            'email' => $otp->email,
            'type' => $otp->type
        ]);
    }
    
    public function created(Otp $otp): void
    {
        Log::info('OTP Observer: New OTP created', [
            'id' => $otp->id,
            'email' => $otp->email,
            'type' => $otp->type,
            'expires_at' => $otp->expires_at
        ]);
    }
    
    public function updated(Otp $otp): void
    {
        if ($otp->wasChanged('is_used') && $otp->is_used) {
            Log::info('OTP Observer: OTP marked as used', [
                'id' => $otp->id,
                'email' => $otp->email,
                'used_at' => $otp->used_at
            ]);
        }
    }
    
    public function deleting(Otp $otp): void
    {
        Log::info('OTP Observer: OTP being deleted', [
            'id' => $otp->id,
            'email' => $otp->email,
            'was_used' => $otp->is_used
        ]);
    }
}
