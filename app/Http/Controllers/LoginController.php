<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session; 
use App\Models\User;

class LoginController extends Controller
{
    public function userLogin()
    {
return "please login";
        // $user_data = User::find(1);
        
        // $terminal_data = $user_data->terminal;
        // $terminalStop_data =  $user_data->terminalStop;
        
        // $route_fare = $terminalStop_data->routeFaresForSession($terminal_data->terminal_name)->get();
        
        // Session::put('user_auth', $user_data);
        // Session::put('route_fear', $route_fare);
         
// return session()->all();
        // return redirect()->route('admin_user.create.booking.view')->with('success', 'session successfully set');
    }
}
