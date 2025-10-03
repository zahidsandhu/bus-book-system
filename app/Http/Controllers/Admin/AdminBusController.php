<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\DTO\Admin\BusDTO;
use Illuminate\Http\Request;
use App\Http\Requests\Admin\BusRequest;
use App\Services\Admin\BusService;
use App\Traits\ResponseTrait;

class AdminBusController extends Controller
{  
     use ResponseTrait;
    public function __construct(protected BusService $busService) {}
    public function index(){
        $data['bus_list'] = $this->busService->getList();
        return view('admin/bus/bus_list',$data);
    }
   
    public function create(){
        return view('admin/bus/add_bus');
    }
    
    public function busStoreUpdate(BusRequest $request, $id){
        try{
            $update_id = base64_decode($id,true);
            
            $dto = BusDTO::fromArray($request->all());
            $bus = $this->busService->createOrUpdate($dto,$update_id);
            
            $message = ($update_id == 0)? "Bus created successfully" :"Bus data updated successfully";
            // if ($request->expectsJson()) {
            //     return $this->ok($message);
            // }
            if($request->submit_button == 'admin.edit.bus.view'){
                 return $this->notify($message,'success',route($request->submit_button,$id));
            }
            return $this->notify($message,'success',route($request->submit_button));
            
        }catch (\Exception $e) {
            \Log::error('Bus create update failed', ['error' => $e->getMessage()]);
    
            // if ($request->expectsJson()) {
            //     $this->error('Something went wrong while updating bus data. -- '.$e->getMessage(),500);
            // }
    
            return $this->notification('error', 'Something went wrong. Please try again. --'.$e->getMessage());
        } 
        

        
    }
    
    public function edit($id){
        $id = base64_decode($id ,true);
        
        $data['bus_detail'] = $this->busService->getDetail($id);
        return view('admin/bus/edit_bus',$data);
    }
    public function activeBanBus($id,$status){
        try{
            $id = base64_decode($id,true);
            $status = base64_decode($status,true);
            
           $result = $this->busService->busActiveBan($id,$status);
            
            // if ($request->expectsJson()) {
            //     return $this->ok($result);
            // }
                return $this->notification($result['message'],$result['type']);
            
        }catch(Exception $e){
            \Log::error('Bus save update failed', ['error' => $e->getMessage()]);
            // if ($request->expectsJson()) {
            //     return $this->error('Something went wrong while updating  bus status.'.$e->getMessage(),500);
            // }
            return $this->notification('Something went wrong. Please try again. -- '.$e->getMessage(),'error'); 
        }
    }
}