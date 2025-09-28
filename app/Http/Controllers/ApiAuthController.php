<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class ApiAuthController extends Controller
{
    // Register
    public function register(Request $request){
        $request->validate([
            'name'=>'required|string|max:255',
            'email'=>'required|email|unique:users,email',
            'password'=>'required|min:6'
        ]);

        $user = User::create([
            'name'=>$request->name,
            'email'=>$request->email,
            'password'=>Hash::make($request->password),
        ]);

        // Send welcome email
        Mail::raw("Welcome {$user->name}, your account is created!", function($message) use ($user){
            $message->to($user->email)->subject('Welcome!');
        });

        return response()->json(['status'=>'success','message'=>'User registered successfully']);
    }

    // Login
    public function login(Request $request){
        $request->validate([
            'email'=>'required|email',
            'password'=>'required'
        ]);

        $user = User::where('email',$request->email)->first();
        if(!$user || !Hash::check($request->password,$user->password)){
            return response()->json(['status'=>'error','message'=>'Invalid credentials'],401);
        }

        return response()->json(['status'=>'success','message'=>'Login successful']);
    }

    // Forgot Password
    public function forgotPassword(Request $request){
        $request->validate(['email'=>'required|email']);

        $user = User::where('email',$request->email)->first();
        if(!$user){
            return response()->json(['status'=>'error','message'=>'User not found'],404);
        }

        // Generate temporary password
        $tempPassword = rand(10000000,99999999);

        $user->password = Hash::make($tempPassword);
        $user->save();

        // Send email
        Mail::raw("Your temporary password is: {$tempPassword}", function($message) use ($user){
            $message->to($user->email)->subject('Password Reset');
        });

        return response()->json(['status'=>'success','message'=>'Temporary password sent via email']);
    }

    // Reset Password (with temporary password)
    public function resetPassword(Request $request){
        $request->validate([
            'email'=>'required|email',
            'temp_password'=>'required',
            'new_password'=>'required|min:6|confirmed'
        ]);

        $user = User::where('email',$request->email)->first();
        if(!$user){
            return response()->json(['status'=>'error','message'=>'User not found'],404);
        }

        if(!Hash::check($request->temp_password,$user->password)){
            return response()->json(['status'=>'error','message'=>'Invalid temporary password'],401);
        }

        $user->password = Hash::make($request->new_password);
        $user->save();

        return response()->json(['status'=>'success','message'=>'Password reset successfully']);
    }
}
