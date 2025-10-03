<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Stop extends Model
{
    protected $fillable = [
            'terminal_stop_id',
            'stop_name',
            'city_terminal',
            'status'
        ];
        
    public function terminalStop(){
        return $this->belongsTo(TerminalStop::class);
    }
}
