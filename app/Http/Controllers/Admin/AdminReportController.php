<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Traits\ResponseTrait;

class AdminReportController extends Controller
{  
     use ResponseTrait;
  
    public function index(){
        return view('admin/report/report_list');
    }

}