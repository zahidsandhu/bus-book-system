<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\TerminalRequest;
use App\Services\Admin\TerminalServices;
use App\Traits\ResponseTrait;
use App\Models\Admin\Terminal;
// use App\Models\Admin\TerminalStop;
// use App\Models\Admin\Stop;

class AdminTerminalController extends Controller
{
    use ResponseTrait;
    public function __construct(protected TerminalServices $service){}
    
    public function index()
    {
         $data['terminal_list'] = $this->service->getList();
        return view('admin/terminal/terminal_list',$data);
    }
   
    public function create()
    { 
        return view('admin/terminal/add_terminal');
    }
    // TerminalRequest
    public function terminalStoreUpdate(TerminalRequest $request, $id){
        try{
            // return $request->all();
            $update_id = base64_decode($id,true);
           
            $bus = $this->service->createOrUpdate($request,$update_id);
            
            $message = ($update_id == 0)? "Terminal created successfully" :"Terminal data updated successfully";
            
            if($request->submit_button == 'admin.edit.terminal.view'){
                 return $this->notify($message,'success',route($request->submit_button,$id));
            }
            return $this->notify($message,'success',route($request->submit_button));
            
        }catch (\Exception $e) {
            \Log::error('Terminal create update failed', ['error' => $e->getMessage()]);
    
           return $this->notification('Something went wrong. Please try again. --'.$e->getMessage(),'error');
        } 
    }
    public function activeBanTerminal($id,$status){
        $id = base64_decode($id , true);
        $status = base64_decode($status , true);
        $find = Terminal::find($id);
        if(!$find){
            return $this->notification('Something went wrong. Please try again.','error');
        }
        
        $find->status = $status;
        
        if($find->save()){
            return $this->notification('Terminal successfully update.','success');
        }
        return $this->notification('Something went wrong. Please try again.','error');
    }
    public function edit($id){
        $id = base64_decode($id ,true);
        
         $data['terminal_detail'] = $this->service->getDetail($id);
        return view('admin/terminal/edit_terminal',$data);
    }
    
    public function fare($name)
    {
        return view('admin/fare/add_fare');
    }
}