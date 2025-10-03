<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class ContactUs extends Model
{
   protected $fillable = [
        'phone',
        'email',
        'web_address',
    ];
}
