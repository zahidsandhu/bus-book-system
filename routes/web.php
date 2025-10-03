<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\Website\WebsiteController;
use App\Http\Controllers\Website\Services\ServicesController;
use App\Http\Controllers\Website\Booking\BookingController;
use App\Http\Controllers\Website\About\AboutController;
use App\Http\Controllers\Website\ContactUs\ContactUsController;

Route::controller(WebsiteController::class)->group(function(){
    Route::get('/', 'index')->name('website.home.view');
});

Route::controller(ServicesController::class)->group(function(){
    Route::get('/services', 'index')->name('website.service.view');
});

Route::controller(BookingController::class)->group(function(){
    Route::get('/booking', 'index')->name('website.booking.view');
});

Route::controller(AboutController::class)->group(function(){
    Route::get('/about-us', 'index')->name('website.about.view');
});

Route::controller(ContactUsController::class)->group(function(){
    Route::get('/contact-us', 'index')->name('website.contact.us.view');
});

Route::controller(RegisterController::class)->group(function(){
    Route::match(['post', 'put'], 'save-update-users/{id}', 'storeUpdate')->name('save.update.user.and.admin.user.action');
    Route::get('login/', 'LoginView')->name('website.login.view');
    Route::post('employee-login', 'employeeLogin')->name('website.employee.login');
});

Route::get('/logout',function(){
    session()->flush();
    return redirect()->route('website.home.view');
});