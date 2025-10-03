<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminDepartureController extends Controller
{
    public function index()
    {
        return view('admin/departure/departure_list');
    }
   
    public function create()
    {
        return view('admin/departure/add_departure');
    }
    
    public function edit($id)
    {
        return view('admin/departure/edit_departure');
    }
}