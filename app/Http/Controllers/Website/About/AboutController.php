<?php

namespace App\Http\Controllers\Website\About;

use App\Http\Controllers\Controller;

class AboutController extends Controller
{

    public function index()
    {
        return view('website/about/about');
    }
}