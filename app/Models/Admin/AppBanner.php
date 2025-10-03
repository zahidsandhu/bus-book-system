<?php

namespace App\Models\Admin;

use Illuminate\Database\Eloquent\Model;

class AppBanner extends Model
{
    protected $fillable = [
        'type',
        'upload_banner',
        'status'
    ];
}
