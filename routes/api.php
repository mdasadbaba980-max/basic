<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiAuthController;
use App\Http\Controllers\ApiOtpController;
use App\Http\Controllers\ApiUserController;


// 🔹 authentication ka sara route

Route::post('/register', [ApiAuthController::class, 'register']);
Route::post('/login', [ApiAuthController::class, 'login']);
Route::post('/logout', [ApiAuthController::class, 'logout']);


// 🔹 OTP ka sara route

Route::post('/otp/generate', [ApiOtpController::class, 'generateOtp']);
Route::post('/otp/verify', [ApiOtpController::class, 'verifyOtp']);


// 🔹 admin jo kisi b user ko verify kar skta ha

Route::middleware('auth.basic')->group(function () {
    Route::post('/otp/admin-verify', [ApiOtpController::class, 'adminVerifyUser']);
});

// 🔹 reset or forget ka rout

Route::post('/password/forgot', [ApiAuthController::class, 'forgotPassword']);
Route::post('/password/reset', [ApiAuthController::class, 'resetPassword']);
