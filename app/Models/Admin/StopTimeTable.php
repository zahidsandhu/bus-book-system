<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class StopTimeTable extends Model
{
    protected $fillable = [
                            'timetable_id',
                            'stop_name',
                            'stop_bus_arrival_time',
                            'stop_bus_departure_time',
                            'online_booking_status',
                            'status'
                            ];
                            
    public function timeTable(){
        return $this->belongsTo(Timetable::class);
    }
}
