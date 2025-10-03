<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Exception;

class AdminAdvanceBooking extends Controller
{
    use ResponseTrait;
    
    public function index(Request $request)
    {
        
        return view('admin/setting/advance_booking/advance_booking');
    }

}