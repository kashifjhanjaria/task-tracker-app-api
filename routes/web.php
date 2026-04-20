<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\EmailVerificationController;
use App\Http\Controllers\PasswordResetController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});
// Route::resource('task', TaskController::class);
Route::middleware('guest')->group(function () {
        Route::get('login', [AuthController::class, 'showLoginForm'])->name('login');
        Route::post('login', [AuthController::class, 'login'])->name('login.post')->middleware('throttle:login');
        Route::get('register', [AuthController::class, 'showRegistrationForm'])->name('register');
        Route::post('register', [AuthController::class, 'register'])->name('register.post');
        Route::get('forget-password' , [PasswordResetController::class , 'showForgetPasswordForm'])->name('password.request');
        Route::post('forget-password' , [PasswordResetController::class , 'sendResetLinkEmail'])->name('password.email');
        Route::get('reset-password/{token}' , [PasswordResetController::class , 'showPasswordResetForm'])->name('password.reset');
        
        Route::post('reset-password' , [PasswordResetController::class , 'reset'])->name('password.store');
});
Route::middleware('auth')->group(function () {
    Route::get('email/verify', [EmailVerificationController::class, 'show'])->name('verification.notice');
    Route::get('email/verify/{id}/{hash}', [EmailVerificationController::class, 'verify'])->middleware('signed')->name('verification.verify');
    // Route::post('email/resend', [EmailVerificationController::class, 'resend'])->name('verification.resend');
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    Route::post('/email/verification-notification', [EmailVerificationController::class, 'resend'])->name('verification.send');
    });
Route::middleware(['auth' , 'verified'])->group(function () {
    Route::get('dashboard', [DashboardController::class , 'index'])->name('dashboard');
    Route::redirect('/', 'dashboard');
});
