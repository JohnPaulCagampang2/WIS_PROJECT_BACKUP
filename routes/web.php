<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangayController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;

// ---------------------------------------
// AUTHENTICATION ROUTES
// ---------------------------------------
Route::get('/', [AuthController::class, 'showRoleSelection'])->name('select.role');

Route::get('/login/{role}', [AuthController::class, 'showLoginForm'])->name('login.form');
Route::post('/login/{role}', [AuthController::class, 'login'])->name('login');

Route::get('/register/{role}', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register/{role}', [AuthController::class, 'register'])->name('register');

Route::post('/logout', [AuthController::class, 'logout'])->name('logout');


// ---------------------------------------
// DASHBOARD ROUTES (Protected by auth)
// ---------------------------------------
Route::middleware(['auth'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/staff/dashboard', [StaffController::class, 'index'])->name('staff.dashboard');
    Route::get('/user/dashboard', [UserController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/barangay/dashboard', [BarangayController::class, 'index'])->name('barangay.dashboard');
});
