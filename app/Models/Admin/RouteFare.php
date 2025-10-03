<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class RouteFare extends Model
{
    protected $fillable = [
        'terminal_id',
        'terminal_stop_id',
        'stop_id',
        'from',
        'to',
        'regular_price',
        'discount_price',
        'status',
    ];
    
    // Relationships
    public function terminal()
    {
        return $this->belongsTo(Terminal::class)->where('status',1)->select('id','terminal_name','to_city_name','regular_price','discount_price');
    }

    public function terminalStop()
    {
        return $this->belongsTo(TerminalStop::class)->where('status',1)->select('id','city_terminal_name');
    }

    public function stop()
    {
        return $this->belongsTo(Stop::class)->where('status',1);
    }

}
