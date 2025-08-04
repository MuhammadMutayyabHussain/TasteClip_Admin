<?php

namespace App\Http\Controllers\ManagementControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index()
    {
      return view('backend.admin.userlist');
    }
}
