<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model; 

class Terminal extends Model
{
    protected $fillable = [
            'terminal_name',
            'to_city_name',
            'regular_price',
            'discount_price',
            'city_terminal',
            'status'
        ];
    public function timetables(){
        return $this->hasMany(Timetable::class)->with('stopTimetable');
    }
    public function userTimetables(){
        return $this->hasMany(Timetable::class);
    }
    protected function getCityTerminalAttribute($value){
           return $value ? array_map('trim', explode(',', $value)) : [];
    }
    public function terminalStop(){
        return $this->hasMany(TerminalStop::class)->where('status',1)->with('stops');
    }
    // use for only booking time on admin user session set start
    public function timetablesAccordingUser(){
        // here terminal_stop_id set from user session
        // return $this->hasMany(Timetable::class)->where('terminal_stop_id',22)->with('stopTimetable');
        return $this->hasMany(Timetable::class)->where('terminal_stop_id', session('user_auth')->city_terminal)->with('stopTimetable');   
    }
    // use for only booking time on admin user session set end
    public function terminalStopWithFare(){
        return $this->hasMany(TerminalStop::class)->where('status',1)->orderBy('id')->with('routeFares');
    }
    public function terminalWithOutStop(){
        return $this->hasMany(TerminalStop::class)->where('status',1);
    }
    public function routeFares(){
        return $this->hasMany(RouteFare::class)->orderBy('terminal_stop_id');
    }
    
}
