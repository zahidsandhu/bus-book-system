<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class TerminalStop extends Model
{
    protected $fillable = [
        'terminal_id',
        'city_terminal_name',
        'status',
    ];
    public function terminal(){
        return $this->belongsTo(Terminal::class, 'terminal_id');
    }
     // Has many Stops
    public function stops(){
        return $this->hasMany(Stop::class)->where('status',1);
    }
    public function timetables(){
        return $this->hasMany(Timetable::class);
    }
    public function routeFares(){
        return $this->hasMany(RouteFare::class)->orderBy('terminal_stop_id');
    }
    // only use for sesstion time start
    public function routeFaresForSession($from){
        // return $from;
        return $this->hasMany(RouteFare::class)->where('from',$from);
    }
    // only use for sesstion time start
}
