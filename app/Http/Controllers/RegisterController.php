<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Requests\RegisterUserRequest;
use App\Services\RegisterUserService;
use App\DTO\RegisterUserDTO;
use App\Http\Resources\UserLoginResource;
use App\Traits\ResponseTrait;
use App\Models\User;
use Illuminate\Support\Facades\Session; 
use App\Http\Requests\LoginRequest;

class RegisterController extends Controller
{
    use ResponseTrait;
    public function __construct(protected RegisterUserService $service) {}
    
    public function storeUpdate(RegisterUserRequest $request ,$id){
        try{
        // return $request->all();
            $update_id = base64_decode($id,true);
            $dto = RegisterUserDTO::fromArray($request->all());
           
            $user = $this->service->createOrUpdate($dto,$update_id);
            
            
            $message = ($update_id == 0)? "User created successfully" :"User data updated successfully";
        if ($request->expectsJson()) {
                if($update_id == 0) {
                    $user->token = $user->createToken(
                        'API token for ' . $user->email,
                        ['*'],
                        now()->addMonth()
                    )->plainTextToken;
                
                    return new UserLoginResource($user);
                }
                return $this->ok($message);
            }
            if($request->submit_button == 'admin.edit.user.view'){
                 return $this->notify($message,'success',route($request->submit_button,$id));
            }
            return $this->notify($message,'success',route($request->submit_button));
            
        }catch (\Exception $e) {
            \Log::error('User create update failed', ['error' => $e->getMessage()]);
    
            if ($request->expectsJson()) {
                $this->error('Something went wrong while updating user data. -- '.$e->getMessage(),500);
            }
    
            return redirect()->back()->with('error', 'Something went wrong. Please try again.');
        } 
    }
    
    public function userLogin(LoginRequest $request){
         $credentials = $request->only('phone_no');
         $user = User::where($credentials)->first();
         if (!$user || $user->password !== $request->password){
             
             if ($request->expectsJson()) {
               return $this->error('Invalid Credentials.',401);
            }
            return $this->notification('Invalid Credentials','error');
         }
         
         if($request->expectsJson()) {
            $user->token = $user->createToken(
                    'API token for ' . $user->email,
                    ['*'],
                    now()->addMonth()
                )->plainTextToken;
                
                return new UserLoginResource($user);
         }
    }
    
    public function LoginView(){
        return view('website.login.login');
    }
    public function employeeLogin(Request $request){
        $credentials = $request->only('phone_no');
         $user = User::where($credentials)->first();
         
         if(!$user || $user->password !== $request->password){
            return $this->notification('Invalid Credentials','error');
         }
     
        if($user->type == 'admin'){
            // return $user;
            Session::put('user_auth', $user);
            return redirect()->route('admin.dashboard.view')->with('success', 'you are successfully login');
        }elseif($user->type =='admin_user'){
         
        $terminal_data = $user->terminal;
        $terminalStop_data =  $user->terminalStop;
        
        $route_fare = $terminalStop_data->routeFaresForSession($terminal_data->terminal_name)->get();
        
        Session::put('user_auth', $user);
        Session::put('route_fear', $route_fare);
         
         return redirect()->route('admin_user.create.booking.view')->with('success', 'session successfully set');
        }
        // return "asdas";
    }
    
}
