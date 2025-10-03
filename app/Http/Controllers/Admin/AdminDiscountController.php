<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use Exception;

class AdminDiscountController extends Controller
{
    use ResponseTrait;
    
    public function index(Request $request)
    {
        
        return view('admin/setting/discount/discount_list');
    }
    
    public function applyDiscount(Request $request)
    {
        
        return view('admin/setting/discount/add_discount');
    }

}