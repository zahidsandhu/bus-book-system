<?php
namespace App\Http\Controllers\AdminUser;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminUserDashboardController extends Controller
{
    public function index()
    {
        return session()->all();
        return view('admin_user/index');
    }
}