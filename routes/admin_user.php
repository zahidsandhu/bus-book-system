<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminUser\AdminUserDashboardController;
use App\Http\Controllers\AdminUser\ReportController;
use App\Http\Controllers\AdminUser\TicketBookingController;
use App\Http\Controllers\SeatBookingController;
use App\Http\Controllers\LoginController;

Route::middleware(['admin_user_middleware'])->group(function(){
    
    Route::controller(AdminUserDashboardController::class)->group(function(){
        Route::get('/dashboard','index')->name('dashboard.view');
    });
    
    Route::controller(SeatBookingController::class)->group(function(){
        Route::post('/check-seat-bocked-or-not','CheckSeatExist')->name('check.seat.booked.or.not');
        Route::post('/check-available-seats','CheckAvailableSeats')->name('check.available.seats');
        Route::post('/confirm-holding-seats','confirmHoldingSeats')->name('confirm.holding.seats');
        Route::post('/update-booking-status', 'updateStatus')->name('update.seat.status');
        Route::post('/add-bus-for-booking', 'AddBusForBooking')->name('add.bus.for.booking');
        Route::get('/get-seat-list','getSeatList')->name('get.seat.list.view');
    });
    
    Route::controller(ReportController::class)->group(function(){
    Route::post('/reports','index')->name('report.view');
    Route::get('/report-for-police','policePrint')->name('report.for.police.view');
    Route::get('/report-for-office','officePrint')->name('report.for.office.view');
});
    
    Route::controller(TicketBookingController::class)->group(function(){ 
        Route::get('/create-booking','index')->name('create.booking.view');
    });
    
    Route::controller(LoginController::class)->group(function () {
        Route::get('/set-login-session', 'userLogin')->name('set.user.login.session.action');
    });
}); 