<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Timetable extends Model
{
    protected $fillable = [
            'terminal_id',
            'terminal_stop_id',
            'city_terminal_name',
            'departure_destination',
            'bus_arrival_time',
            'bus_departure_time',
            'last_destination_time',
            'online_booking_status',
            'status'
        ];
        
    public function terminal(){
        return $this->belongsTo(Terminal::class)->where('status',1);
    }
    
    public function terminalStop(){
        return $this->belongsTo(TerminalStop::class);
    }
    public function stopTimetable(){
        return $this->hasMany(StopTimeTable::class)->where('status',1);
    }
}
