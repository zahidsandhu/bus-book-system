<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Bus extends Model
{
    protected $fillable = [
            "bus_name",
            "bus_no",
            "uan_no",
            "seats",
            "type",
        ];
}
