<?php

namespace App\Http\Controllers\ManagementControllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class FeedbackController extends Controller
{
    public function resturentList()
    {
        return view('backend.admin.resturentlist');
    }
    public function branchList()
    {
        return view('backend.admin.branchlist');
    }
    public function branchFeedback()
    {
        return view('backend.admin.branchfeedback');
    }
    public function reportFeedback()
    {
        return view('backend.admin.reportfeedback');
    }

}
