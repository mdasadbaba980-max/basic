<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class ApiAuthMiddleware
{
    /**
     * Handle an incoming request.
     * Check if the API request has valid username and password in headers.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Get credentials from headers
        $username = $request->header('username');
        $password = $request->header('password');

        // Get valid credentials from .env (defaults provided)
        $validUsername = env('API_USERNAME', 'developer');
        $validPassword = env('API_PASSWORD', 'secret123');

        // If credentials do not match, return 401 Unauthorized
        if ($username !== $validUsername || $password !== $validPassword) {
            return response()->json([
                'status' => 'error',
                'message' => 'User Unauthorized'
            ], 401);
        }

        // Credentials valid → allow request to proceed
        return $next($request);
    }
}
