<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AddBusToBooking extends Model
{
    protected $fillable = [
                        'terminal_id',
                        'date',
                        'travel_time',
                        'from_terminal',
                        'to_terminal',
                        'bus_number',
                        'adda',
                        'hakri',
                        'others',
                        'other_description',
                    ];

}
