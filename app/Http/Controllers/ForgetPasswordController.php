<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\Web\SendOtpRequest;
use App\Http\Requests\Web\VerifyOtpRequest;
use App\Http\Requests\Web\ResetPasswordRequest;
use App\Interfaces\OtpServiceInterface;
use App\DTO\OtpRequestDto;
use App\DTO\OtpVerificationDto;
use App\DTO\PasswordResetDto;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\View\View;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

use App\Traits\ResponseTrait;

class ForgetPasswordController extends Controller implements HasMiddleware
{
    use ResponseTrait;
    
    public function __construct(
        private readonly OtpServiceInterface $otpService
    ) {}
    
    public static function middleware(): array
    {
        return [
            new Middleware('throttle:3,1', only: ['sendOtp']),
            new Middleware('throttle:10,1', only: ['verifyOtp']),
            new Middleware('throttle:10,1', only: ['resetPassword']),
        ];
    }
    
    public function showForgotPasswordForm()
    {
        return view('website/pages/forgetPassword/forgot-password');
    }
    
    public function showVerifyOTPForm()
    {
        return view('website/pages/forgetPassword/verify_otp');
    }
    
    public function sendOtp(SendOtpRequest $request)
    {
        try {
            $dto = OtpRequestDto::fromRequest(
                data: $request->validated(),
                ipAddress: $request->ip(),
                userAgent: $request->userAgent()
            );
            
            $result = $this->otpService->sendOtp($dto);
            
            // =================================================================API Response
            
                if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
                    return $result['success'] 
                        ? response()->json([
                            'success' => true,
                            'message' => $result['message'],
                            'expires_at' => $result['expires_at'],
                            'expires_in_seconds' => $result['expires_in_seconds']
                        ], 200)
                        : response()->json([
                            'success' => false,
                            'message' => $result['message'],
                            'code' => $result['code']
                        ], $this->getErrorStatusCode($result['code']));
                }
            
            // Normal form submit - redirect to verify OTP page
            return redirect()->route('web.verify.otp')->with($request->only('email'));
            
        } catch (\Exception $e) {
            
            // Log the error for debugging
            \Log::error('Send OTP Error: ' . $e->getMessage());
            
            if ($request->expectsJson() || $request->wantsJson() || $request->ajax()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Something went wrong: ' . $e->getMessage(),
                    'code' => 'SERVER_ERROR'
                ], 500);
            }
            
            // Normal request error response
            return redirect()->back()
                ->with('error', 'Something went wrong. Please try again.')
                ->withInput($request->only('email'));
        }
    }
    
    /**
     * =============== Verify OTP
     */
     
    public function verifyOtp(VerifyOtpRequest $request)
    {
    try{
        $dto = OtpVerificationDto::fromRequest(
            data: $request->validated(),
            ipAddress: $request->ip(),
            userAgent: $request->userAgent()
        );
        
        $result = $this->otpService->verifyOtp($dto);
        
        if ($result['success']) {
            // Generate secure reset token
            $resetToken = bin2hex(random_bytes(32));
            
            // For API - store in cache/database, for Web - store in session
            
            if ($request->expectsJson() || $request->wantsJson()) {
                
                // Store in cache for API (you can also use database)
                
                cache()->put("reset_token_{$resetToken}", [
                    'user_id' => $result['user_id'],
                    'old_password_hash' => $result['old_password_hash'],
                    'created_at' => now()->timestamp
                ], now()->addMinutes(10));
                
                return $this->ok($result['message'], [
                    'reset_token' => $resetToken,
                    'expires_in_seconds' => 600 // 10 minutes
                ]);
            } else {
                
                // Store in session for Web
                
                session([
                    'password_reset_token' => $resetToken,
                    'user_id' => $result['user_id'],
                    'old_password_hash' => $result['old_password_hash'],
                    'token_expires_at' => now()->addMinutes(10)->timestamp
                ]);
                
                return redirect()->route('web.reset.password.form', ['token' => $resetToken])
                    ->with('success', $result['message']);
            }
        }
        
        // API Error case
        
        if ($request->expectsJson() || $request->wantsJson()) {
            return $this->error($result['message'], $this->getErrorStatusCode($result['code']));
        }
        
        // Error case - back to OTP form with error
        
        return redirect()->back()
            ->with('error', $result['message'])
            ->with('code', $result['code'])
            ->withInput($request->only('email'));
            
    }catch (\Exception $e) {
        Log::error('Verify OTP Error: ' . $e->getMessage());
        
        if ($request->expectsJson() || $request->wantsJson()) {
            return $this->error('OTP verification failed. Please try again.', 500);
        }
        
        return redirect()->back()
            ->with('error', 'OTP verification failed. Please try again.')
            ->withInput($request->only('email'));
    }
}
    
    /**
     * ========================== Reset user password
     */
     
    public function resetPassword(ResetPasswordRequest $request)
    {
        try {
            // return $request->all();
            $dto = PasswordResetDto::fromRequest($request->validated());
            
            // Verify reset token
            
            $isApi = $request->expectsJson() || $request->wantsJson();
            
            $tokenData = $isApi 
                ? $this->getApiTokenData($dto->resetToken)
                : $this->getWebTokenData($dto->resetToken);
            
            if (!$tokenData) {
                $message = 'Invalid or expired reset token';
                
                if ($isApi) {
                    return $this->error($message, 400);
                }
                
                return redirect()->route('web.forgot.password')->with('error', $message);
            }
            
            $user = User::find($tokenData['user_id']);
            
            if (!$user) {
                
                $message = 'User not found';
                
                if ($isApi) {
                    return $this->error($message, 404);
                }
                
                return redirect()->back()->with('error', $message);
            }
            
            // Verify old password hasn't changed (security check)
            
            if ($user->password !== $tokenData['old_password_hash']) {
                
                Log::warning('Password reset attempt with mismatched old password', [
                    'user_id' => $tokenData['user_id'],
                    'ip_address' => $request->ip()
                ]);
                
                $this->clearResetData($dto->resetToken, $isApi);
                $message = 'Password has been changed. Please request a new OTP.';
                
                if ($isApi) {
                    return $this->error($message, 400);
                }
                
                return redirect()->route('web.forgot.password')->with('error', $message);
            }
            
            // Update password
            $user->update([
                'password' => $dto->password,
                'email_verified_at' => $user->email_verified_at ?? now()
            ]);
            
            // Clear token data
            $this->clearResetData($dto->resetToken, $isApi);
            
            Log::info('Password reset successful', [
                'user_id' => $tokenData['user_id'],
                'ip_address' => $request->ip()
            ]);
            
            $message = 'Password has been reset successfully';
            
            if ($isApi) {
                
                return $this->ok($message . '. You can now login with your new password.');
            }
            
            return redirect()->route('web.login.view')
                ->with('success', $message . '. Please login with your new password.');
                
        } catch (\Exception $e) {
            Log::error('Password reset failed', [
                'error' => $e->getMessage(),
                'ip_address' => $request->ip()
            ]);
            
            if ($request->expectsJson() || $request->wantsJson()) {
                return $this->error('Password reset failed. Please try again.', 500);
            }
            
            return redirect()->back()
                ->with('error', 'Password reset failed. Please try again.');
        }
    }
    
    // ================= HELPER METHODS =================
    
    /**
     * Get error status code based on error code
     */
    private function getErrorStatusCode(string $code): int
    {
        return match($code) {
            'USER_NOT_FOUND' => 404,
            'RESEND_COOLDOWN' => 429,
            'INVALID_OTP' => 400,
            'SEND_FAILED', 'VERIFICATION_FAILED' => 500,
            default => 400
        };
    }
    
    /**
     * Get token data for API requests
     */
    private function getApiTokenData(string $token): ?array
    {
        $data = cache()->get("reset_token_{$token}");
        
        if (!$data) {
            return null;
        }
        
        // Check if token is expired (10 minutes)
        if (now()->timestamp - $data['created_at'] > 600) {
            cache()->forget("reset_token_{$token}");
            return null;
        }
        
        return $data;
    }
    
    /**
     * Get token data for Web requests
     */
    private function getWebTokenData(string $token): ?array
    {
        if (!$this->isValidResetSession($token)) {
            return null;
        }
        
        $userId = session('user_id');
        $oldPasswordHash = session('old_password_hash');
        
        if (!$userId || !$oldPasswordHash) {
            return null;
        }
        
        return [
            'user_id' => $userId,
            'old_password_hash' => $oldPasswordHash
        ];
    }
    
    /**
     * Clear reset data based on request type
     */
    private function clearResetData(string $token, bool $isApi): void
    {
        if ($isApi) {
            cache()->forget("reset_token_{$token}");
        } else {
            $this->clearResetSession();
        }
    }
    
    /**
     * ======================= Show reset password form
     */
     
    public function showResetPasswordForm(Request $request)
    {
        $token = $request->query('token');
        
        if (!$this->isValidResetSession($token)) {
            return redirect()->route('web.forgot.password')
                           ->with('error', 'Invalid or expired reset token');
        }

        return view('website/pages/forgetPassword/reset_password', compact('token'));
    }
    
    /**
     * ======================== Check if reset session is valid
     */
     
    private function isValidResetSession(?string $token): bool
    {
        if (!$token || session('password_reset_token') !== $token) {
            return false;
        }

        $expiresAt = session('token_expires_at');
        if (!$expiresAt || now()->timestamp > $expiresAt) {
            $this->clearResetSession();
            return false;
        }

        return session()->has(['user_id', 'old_password_hash']);
    }
    
    /**
     * ================== Clear reset session data
     */
     
    private function clearResetSession(): void
    {
        session()->forget([
            'password_reset_token',
            'user_id',
            'old_password_hash',
            'token_expires_at'
        ]);
    }
    
}
