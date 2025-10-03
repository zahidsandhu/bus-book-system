<?php

namespace App\Http\Controllers\Website\Services;

use App\Http\Controllers\Controller;

class ServicesController extends Controller
{

    public function index()
    {
        return view('website/service/service');
    }
}