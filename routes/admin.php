<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\AdminBusController;
use App\Http\Controllers\Admin\AdminTerminalController;
use App\Http\Controllers\Admin\AdminDepartureController;
use App\Http\Controllers\Admin\AdminTimetableController;
use App\Http\Controllers\Admin\AdminBannerController;
use App\Http\Controllers\Admin\AdminContactController;
use App\Http\Controllers\Admin\AdminNoteController; 
use App\Http\Controllers\SeatBookingController;
use App\Http\Controllers\Admin\AdminReceiptController;
use App\Http\Controllers\Admin\AdminPassengerController;
use App\Http\Controllers\Admin\AdminReportController;
use App\Http\Controllers\Admin\AdminDiscountController;
use App\Http\Controllers\Admin\AdminAdvanceBooking;

Route::middleware(['admin_middleware'])->group(function(){
    
    Route::controller(AdminReceiptController::class)->group(function(){
        Route::get('/office-receipt','index')->name('office.receipt.view');
        Route::get('/police-receipt','policeReceipt')->name('police.receipt.view');
        Route::get('/ticket-receipt','ticketReceipt')->name('ticket.receipt.view');
    }); 
    
    Route::controller(AdminPassengerController::class)->group(function(){
        Route::get('/passenger-list','index')->name('passenger.list.view');
    });
    
    Route::controller(AdminDiscountController::class)->group(function(){
        Route::get('/discount-list','index')->name('discount.list.view');
        Route::get('/apply-discount','applyDiscount')->name('apply.discount.view');
    });
    
    Route::controller(AdminAdvanceBooking::class)->group(function(){
        Route::get('/advance-booking','index')->name('advance.booking.view');
    });
    
    Route::controller(AdminReportController::class)->group(function(){
        Route::get('/report-list','index')->name('report.list.view');
    });
    
    Route::controller(SeatBookingController::class)->group(function(){
        Route::post('/check-seat-bocked-or-not','CheckSeatExist')->name('check.seat.booked.or.not');
        Route::post('/check-available-seats','CheckAvailableSeats')->name('check.available.seats');
        Route::post('/confirm-holding-seats','confirmHoldingSeats')->name('confirm.holding.seats');
        Route::post('/update-booking-status', 'updateStatus')->name('update.seat.status');
        Route::get('/get-seat-list','getSeatList')->name('get.seat.list.view');
    });
    
    Route::controller(AdminDashboardController::class)->group(function(){
        Route::get('/dashboard','index')->name('dashboard.view');
    });
    
    Route::controller(AdminUserController::class)->group(function(){
        Route::get('/employee-list','index')->name('user.list.view');
        Route::get('/users-list','clientList')->name('clients.lists.view');
        Route::get('/add-user','create')->name('add.user.view');
        Route::get('/edit-user/{id}','edit')->name('edit.user.view');
        Route::get('active-ban-users/{id}/{status}','activeBanUser')->name('active.ban.user.action');
    });
    
    Route::controller(AdminBusController::class)->group(function(){
        Route::get('/bus-list','index')->name('bus.list.view');
        Route::get('/add-bus','create')->name('add.bus.view');
        Route::get('/edit-bus/{id}','edit')->name('edit.bus.view');
        Route::get('/active-or-ban/{id}/{status}','activeBanBus')->name('active.or.ban.bus');
        Route::match(['PUT', 'POST'],'/edit-and-store-bus/{bus}','busStoreUpdate')->name('edit.store.bus');
    });
    
    Route::controller(AdminBannerController::class)->group(function(){
        Route::get('/banner-list/{type?}','index')->name('banner.list.view');
        Route::get('/add-banner','create')->name('add.banner.view');
        Route::get('/update-banner/{id}','edit')->name('update.banner.view');
        
        Route::post('app-banners-save-update/{id}','saveUpdate')->name('app.banners.save.update.action');
        Route::get('app-banners-active-ban/{id}','activeBan')->name('app.banners.active.ban');
        Route::get('app-banners-delete/{id}','destroy')->name('app.banners.delete.action');
        
        
    });
    
    Route::controller(AdminContactController::class)->group(function(){
        Route::get('/add-and-update-contacts','index')->name('add.update.contact.view');
        Route::post('store-and-update-contacts-us/{id?}','storeUpdate')->name('add.update.contact.action.method');
    }); 
    
    Route::controller(AdminNoteController::class)->group(function(){
        Route::get('/notes-list','index')->name('note.list.view');
        Route::get('/add-notes','create')->name('add.note.view');
        Route::get('/edit-notes/{id}','edit')->name('edit.note.view');
        
        Route::post('notes-save-update/{id?}','storeOrUpdate')->name('notes.save.update.action');
        Route::get('notes-delete-action/{id}','destroy')->name('notes.delete.action');
        Route::get('notes-active-ban-toggle/{id}','activeBan')->name('notes.active.ban.toggle.action');
    });
    
    Route::controller(AdminTimetableController::class)->group(function(){
        Route::get('/timetable-list','index')->name('timetable.list.view');
        Route::get('/add-timetable','create')->name('add.timetable.view');
        Route::get('/edit-timetable/{terminal_id?}/{destination?}','edit')->name('edit.timetable.view');
        Route::get('delete-timetable/{id}','deleteTimeTable')->name('delete.timetable.action.function');
        Route::get('active-or-ban-timetable/{id}/{status}','activeBanTimeTable')->name('active.or.ban.time.table.function');
        
        Route::post('save-update-time-table/{id?}','storeTimeTable')->name('save.update.terminal.time.table.action');
        
        Route::post('save-update-route-fare/{id?}','storeRouteFare')->name('save.update.route.fare.action');
        Route::get('/add-route-fare/{id?}','terminalTime')->name('add.terminal.time.view');
        Route::get('/route-fare-list','FareList')->name('route.fare.list.view');
    });
    
    Route::controller(AdminTerminalController::class)->group(function(){
        Route::get('/terminal-list','index')->name('terminal.list.view');
        Route::get('/add-terminal','create')->name('add.terminal.view');
        Route::get('/edit-terminal/{terminal}','edit')->name('edit.terminal.view');
        // Route::get('/add-fare/{name}','fare')->name('add.terminal.fare.view');
        Route::get('/active-or-ban-terminal/{id}/{status}','activeBanTerminal')->name('active.or.ban.terminal');
        Route::match(['PUT','POST'],'/add-or-update-terminal/{terminal}','terminalStoreUpdate')->name('add..or.update.terminal');
    });
    
    Route::controller(AdminDepartureController::class)->group(function(){
        Route::get('/departure-list','index')->name('departure.list.view');
        Route::get('/add-departure','create')->name('add.departure.view');
        Route::get('/edit-departure/{id}','edit')->name('edit.departure.view');
    });
});