<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Traits\ResponseTrait;
use App\Models\Admin\ContactUs;
use Illuminate\Http\Request;

class AdminContactController extends Controller
{
    use ResponseTrait;
    
    public function index(Request $request)
    {
        $data['contactus'] = ContactUs::latest()->select('id','phone','email','web_address')->first();
        if($request->expectsJson()) {
                return response()->json([
                    'success' => true,
                    'data'    => $data['contactus']
                ]);
            
            }
        return view('admin/setting/contact/contacts',$data);
    }
    
    public function storeUpdate(Request $request,$id=null){
        $request->validate([
            'phone'       => 'required|string|max:15',
            'email'       => 'nullable|email',
            'web_address' => 'nullable|url',
        ]);
        
        try{
           $check = ContactUs::updateOrCreate(
                ['id' => $id],
                [
                    'phone'   => $request->phone ?? '0417788467',
                    'email'   => $request->email ?? '',
                    'web_address'   => $request->web_address ?? '',
                ]);
            
            return $this->notification('Contact us info successfully updated','success');
        }catch (Exception $e) {
            \Log::error('contact us failed', ['error' => $e->getMessage()]);
            
            return $this->notification($e->getMessage(),'error');
        }
    }
    
}