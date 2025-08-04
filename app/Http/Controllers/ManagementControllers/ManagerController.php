<?php

namespace App\Http\Controllers\ManagementControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ManagerController extends Controller
{
    public function index()
    {
      return view('backend.admin.managerlist');
    }
}
