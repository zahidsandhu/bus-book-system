<?php

use App\Http\Controllers\ForgetPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Admin\AdminNoteController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminBannerController;

    
    Route::controller(RegisterController::class)->group(function(){
        Route::match(['post', 'put'], 'save-update-web-users/{id}', 'storeUpdate');
        Route::match(['post'], 'user/login', 'userLogin');
    });
    
    Route::controller(AdminNoteController::class)->group(function(){
     Route::get('admin-side-notes-list','index');
    });
    Route::controller(AdminBannerController::class)->group(function(){
        Route::get('admin-side-banner-list/{type?}','index');
    });
    
    
    Route::controller(AdminContactController::class)->group(function(){
        Route::get('admin-side-contacts-us-detail','index');
    });
    
    Route::controller(ForgetPasswordController::class)->group(function(){
        // Send OTP
        Route::post('/send-otp', 'sendOtp');
        
        // Verify OTP
        Route::post('/verify-otp', 'verifyOtp');
        
        // Reset Password
        Route::post('/reset-password', 'resetPassword');
    });
// Route::middleware(['auth:sanctum', 'api'])->group(function(){
    
// });