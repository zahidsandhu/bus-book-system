<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;

class AdminReceiptController extends Controller
{
    use ResponseTrait;
    
    public function index(){
        return view('admin/receipt/office_receipt');
    }
    
    public function policeReceipt(){
        return view('admin/receipt/police_receipt');
    }
    
    public function ticketReceipt(){
        return view('admin/receipt/ticket_receipt');
    }
    
}