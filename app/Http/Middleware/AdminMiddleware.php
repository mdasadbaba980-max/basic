<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminAuthMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $email = $request->header('email');
        $password = $request->header('password');

        if(!$email || !$password) {
            return response()->json(['status'=>'error','message'=>'Unauthorized: Missing credentials'], 401);
        }

        $admin = User::where('email', $email)->first();

        if(!$admin || $admin->role !== 'admin' || !Hash::check($password, $admin->password)) {
            return response()->json(['status'=>'error','message'=>'Unauthorized: Invalid credentials'], 401);
        }

        return $next($request);
    }
}
