<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class ApiOtpController extends Controller
{
    // 🔹 otp genrate karna ka lia
    public function generateOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        $otp = random_int(10000000, 99999999);
        $expiresAt = Carbon::now()->addMinutes(5);

        Cache::put("otp_{$user->id}", [
            'otp' => $otp,
            'expires_at' => $expiresAt->timestamp
        ], 300);

        Mail::raw("Your OTP is: {$otp}. It will expire in 5 minutes.", function ($message) use ($user) {
            $message->to($user->email)
                    ->subject('Your OTP Code');
        });

        return response()->json([
            'status' => 'success',
            'message' => 'OTP sent to user email successfully',
            'data' => [
                'user_id' => $user->id,
                'expires_at' => $expiresAt->toDateTimeString()
            ]
        ]);
    }

    // 🔹 otp ko verify karna ka lia
    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp' => 'required|digits:8'
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        $otpData = Cache::get("otp_{$user->id}");

        if (!$otpData) {
            return response()->json([
                'status' => 'error',
                'message' => 'OTP not found or expired'
            ], 400);
        }

        if (Carbon::now()->timestamp > $otpData['expires_at']) {
            Cache::forget("otp_{$user->id}");
            return response()->json([
                'status' => 'error',
                'message' => 'OTP expired'
            ], 400);
        }

        if ($request->otp != $otpData['otp']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Invalid OTP'
            ], 400);
        }

        Cache::forget("otp_{$user->id}");

        return response()->json([
            'status' => 'success',
            'message' => 'OTP verified successfully'
        ]);
    }

    // 🔹 basic authentication ka sath 
    public function adminVerifyUser(Request $request)
    {
        $request->validate([
            'user_id' => 'nullable|integer',
            'name'   => 'nullable|string',
            'email'  => 'nullable|email'
        ]);

        // Authenticated admin user
        $admin = Auth::user();

        if (!$admin || $admin->role !== 'admin') {
            return response()->json([
                'status' => 'error',
                'message' => 'Unauthorized (Admin only)'
            ], 401);
        }

        $user = null;
        if ($request->user_id) {
            $user = User::find($request->user_id);
        } elseif ($request->name) {
            $user = User::where('name', $request->name)->first();
        } elseif ($request->email) {
            $user = User::where('email', $request->email)->first();
        }

        if (!$user) {
            return response()->json([
                'status' => 'error',
                'message' => 'User not found'
            ], 404);
        }

        return response()->json([
            'status' => 'success',
            'message' => "User {$user->name} (ID: {$user->id}) verified by admin"
        ]);
    }
}
