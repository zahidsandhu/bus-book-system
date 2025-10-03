<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegisterUserRequest;
use App\Services\RegisterUserService;
use App\DTO\RegisterUserDTO;
use App\Traits\ResponseTrait;
use Illuminate\Http\Request;
use App\Services\Admin\TerminalServices;

class AdminUserController extends Controller
{
    use ResponseTrait;
    public function __construct(protected RegisterUserService $service) {}
    
    public function index(){
       $data['user_list'] = $this->service->getList('admin_user');
        return view('admin/users/user_list',$data);
    }
   public function clientList(TerminalServices $service){
       $data['user_list'] = $this->service->getList('user');
        return view('admin/users/client_list',$data);
   }
    public function create(TerminalServices $service){
        $data['terminal_list'] = $service->getList()->where('status',1);
        return view('admin/users/add_user',$data);
    }
    
    public function edit(TerminalServices $service,$id){
       $id = base64_decode($id,true);
        if($id == null){
            return $this->notification('data not found','info');
        }
         $data['terminal_list'] = $service->getList()->where('status',1);
        $data['user_detail'] = $this->service->getDetail($id);
        
        return view('admin/users/edit_user',$data);
    }
    public function activeBanUser(Request $request,$id,$status){
        try{
            $id = base64_decode($id,true);
            $status = base64_decode($status,true);
            
           $result = $this->service->userActiveBan($id,$status);
            
            if ($request->expectsJson()) {
                return $this->ok($result);
            }
                return $this->notification($result['message'],$result['type']);
            
        }catch(Exception $e){
            \Log::error('Designation save update failed', ['error' => $e->getMessage()]);
            if ($request->expectsJson()) {
                return $this->error('Something went wrong while updating  designation status.'.$e->getMessage(),500);
            }
            return $this->notification('Something went wrong. Please try again. -- '.$e->getMessage(),'error'); 
        }
    }
    public function destroy($id){
        try{
            $check = $this->service->destroy(base64_decode($id,true));
            if($check){
                return $this->notification('user successfully deleted.','success');
            }
                return $this->notification('Something went wrong. Please try again.','error');
            
        }catch (\Exception $e) {
            \Log::error('User create update failed', ['error' => $e->getMessage()]);
    
            if ($request->expectsJson()) {
                $this->error('Something went wrong while updating user data. -- '.$e->getMessage());
            }
    
            return $this->notification('Something went wrong. Please try again.','error');
        }
    }
}