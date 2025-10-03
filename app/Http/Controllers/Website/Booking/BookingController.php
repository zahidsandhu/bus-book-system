<?php

namespace App\Http\Controllers\Website\Booking;

use App\Http\Controllers\Controller;

class BookingController extends Controller
{

    public function index()
    {
        return view('website/booking/booking');
    }
}