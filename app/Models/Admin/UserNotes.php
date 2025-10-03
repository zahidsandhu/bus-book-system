<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class UserNotes extends Model
{
    protected $fillable = [
        'note', 
        'status',
    ];
}
