<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BookingInfo extends Model
{
    protected $fillable = [
        'cnic_no',
        'passenger_name',
        'phone_no',
        'dob',
        'city',
        'gender',
        'total_seats',
        'fare_per_seat',
        'total_fare',
        'cash_receive',
        'change_over',
        'booked_by',
        'payment_type',
        'payment_status',
        'hotal_i_status'
    ];
    
    public function seatBookings(){
        return $this->hasMany(SeatBooking::class);
    }
}
