<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use App\Models\BookingInfo;
use App\Traits\ResponseTrait;

class AdminPassengerController extends Controller
{  
     use ResponseTrait;
  
    public function index(){
         $data['booking_info'] = BookingInfo::with('seatBookings')->get();
        return view('admin/passenger/passenger_list',$data);
    }

}