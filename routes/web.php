<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Dashbord\DashbordController;
use App\Http\Controllers\ManagementControllers\FeedbackController;
use App\Http\Controllers\ManagementControllers\ManagerController;
use App\Http\Controllers\ManagementControllers\UserController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->group(function () {
    Route::get('/dashboard', [DashbordController::class, 'index'])->name('dashboard');
    Route::get('/user/list', [UserController::class, 'index'])->name('user.list');
    Route::get('/manager/list', [ManagerController::class, 'index'])->name('manager.list');
    Route::get('/resturent/list', [FeedbackController::class, 'resturentList'])->name('resturent.list');
    Route::get('/branch/list', [FeedbackController::class, 'branchList'])->name('branch.list');
    Route::get('/branch/feedback', [FeedbackController::class, 'branchFeedback'])->name('branch.feedback');
    Route::get('/report/feedback', [FeedbackController::class, 'reportFeedback'])->name('report.feedback');
    Route::get('/logout', [AuthController::class, 'logout'])->name('admin.logout');
});

// Routes accessible without login
Route::get('/', [AuthController::class, 'login'])->name('admin.login');
Route::post('/login', [AuthController::class, 'authentication'])->name('admin.auth');