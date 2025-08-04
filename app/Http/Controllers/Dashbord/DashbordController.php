<?php

namespace App\Http\Controllers\Dashbord;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class DashbordController extends Controller
{
  public function index()
  {
      $authAdmin = Auth::guard('admin')->user();
  
  
      $information['authAdmin'] = $authAdmin;
      return view('backend.admin.dashboard', $information);
  }
  
  
}
