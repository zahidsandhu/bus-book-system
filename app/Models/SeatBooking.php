<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

/**
 * SeatBooking Model
 * 
 * Seat Status Values:
 * 0 = Available (white background)
 * 1 = Hold (gray background) 
 * 2 = Booked - Male (cyan background #0dcaf0)
 * 3 = Booked - Female (pink background #e83e8c)
 * 4 = Booked - General (red background #dc3545)
 */
class SeatBooking extends Model
{
      protected $fillable = [
        'booking_info_id',
        'add_bus_to_booking',
        'terminal_id',
        'cnic_no',
        'bus_no',
        'timetable_id',
        'city_terminal',
        'departure',
        'destination',
        'travel_date',
        'travel_time',
        'seat_number',
        'expires_at',
        'seat_status',
        'arrival_time',
        'regular_price',
        'discount_price',
        'updated_by',
        'hotal_i_status',
    ];
    protected $casts = [
        'expires_at' => 'datetime',
        'travel_date' => 'date',
        // travel_time stays as string/time
    ];
    
    // Booking belongs to a user (customer who booked seat)
    // public function user(){
    //     return $this->belongsTo(User::class, 'user_id');
    // }

    // Booking belongs to a bus
    public function bus(){
        return $this->belongsTo(Bus::class, 'bus_no','bus_no');
    }
    public function bookedBus(){
        return $this->belongsTo(AddBusToBooking::class);
    }

    // Booking belongs to a terminal
    public function terminal(){
        return $this->belongsTo(Terminal::class, 'terminal_id');
    }

    // Booking belongs to a timetable (schedule)
    public function timetable(){
        return $this->belongsTo(TimeTable::class, 'timetable_id');
    }
    
    // Booking belongs to a BookingInfo (passenger info)
    public function bookingInfo(){
        return $this->belongsTo(BookingInfo::class, 'booking_info_id');
    }
    
    /**
     * Get the CSS class for the seat status
     * 
     * @return string
     */
    public function getSeatStatusClass()
    {
        return match($this->seat_status) {
            0 => 'available',
            1 => 'hold', 
            2 => 'maleSelected',
            3 => 'femaleSelected',
            4 => 'booked',
            default => 'available'
        };
    }
    
    /**
     * Get human readable status name
     * 
     * @return string
     */
    public function getSeatStatusName()
    {
        return match($this->seat_status) {
            0 => 'Available',
            1 => 'Hold',
            2 => 'Booked (Male)',
            3 => 'Booked (Female)', 
            4 => 'Booked (General)',
            default => 'Unknown'
        };
    }
}
