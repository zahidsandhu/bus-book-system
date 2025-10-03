<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class Fare extends Model
{
    protected $fillable = [
            'departure',
            'destination',
            'regular_price',
            'discount_price',
            'status'
        ];
}
