<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function login()
    {
      return view('backend.login');
    }
  
    public function authentication(Request $request)
    {
      $rules = [
        'username' => 'required',
        'password' => 'required'
      ];
  
      $validator = Validator::make($request->all(), $rules);
  
      if ($validator->fails()) {
        return redirect()->back()->withErrors($validator->errors());
      }
  
      // get the username and password which has provided by the admin
      $credentials = $request->only('username', 'password');
  
      if (Auth::guard('admin')->attempt($credentials)) {
        $authAdmin = Auth::guard('admin')->user();
  
        // check whether the admin's account is active or not
        if ($authAdmin->status == 0) {
          $request->session()->flash('alert', 'Sorry, your account has been deactivated!');
  
          // logout auth admin as condition not satisfied
          Auth::guard('admin')->logout();
  
          return redirect()->back();
        } else {
          return redirect()->route('dashboard');
        }
      } else {
        return redirect()->back()->with('alert', 'Oops, username or password does not match!');
      }
    }
    public function logout(Request $request)
  {
    Auth::guard('admin')->logout();

    return redirect()->route('admin.login');
  }
  
}
