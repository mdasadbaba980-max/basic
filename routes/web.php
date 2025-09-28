<?php

use App\Http\Controllers\AuthController;
use Illuminate\Support\Facades\Route;

// ============================
// 🔹 Default route -> Login Page
// ============================
Route::get('/', [AuthController::class, 'showLogin'])->name('home');

// ============================
// 🔹 Register Routes
// ============================
Route::get('/register', [AuthController::class, 'showRegister'])->name('register.form');
Route::post('/register', [AuthController::class, 'register'])->name('register');

// ============================
// 🔹 Login Routes
// ============================
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.form');
Route::post('/login', [AuthController::class, 'login'])->name('login');

// ============================
// 🔹 Welcome Page (Protected)
// ============================
Route::get('/welcome', function () {
    return view('welcome');
})->name('welcome')->middleware('auth');

// ============================
// 🔹 Logout
// ============================
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ============================
// 🔹 Forgot / Reset Password
// ============================

// Show Forgot Password Form
Route::get('forgot-password', [AuthController::class, 'showForgotPasswordForm'])->name('password.request');

// Handle Forgot Password Email
Route::post('forgot-password', [AuthController::class, 'sendResetLink'])->name('password.email');

// Show Reset Password Form
Route::get('reset-password/{token}', [AuthController::class, 'showResetForm'])->name('password.reset');

// Handle Reset Password
Route::post('reset-password', [AuthController::class, 'resetPassword'])->name('password.update');


Route::middleware('apiauth')->group(function () {
    Route::post('/otp/generate', [ApiOtpController::class, 'generateOtp']);
    Route::post('/otp/verify', [ApiOtpController::class, 'verifyOtp']);

    Route::middleware(['auth', 'admin'])->group(function () {
    Route::post('/admin-only-action', [AdminController::class, 'action']);
});

});
