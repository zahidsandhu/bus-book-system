<?php

namespace App\Http\Controllers\Website\ContactUs;

use App\Http\Controllers\Controller;

class ContactUsController extends Controller
{

    public function index()
    {
        return view('website/contact_us/contact_us');
    }
}