@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100" 
     style="background: #fff; overflow: hidden;">
    
    <div class="card border-0 shadow-lg" 
         style="width: 420px; border-radius: 20px; transform: perspective(1000px) rotateX(2deg) rotateY(1deg); transition: all 0.3s ease;">
         
        <div class="card-body p-5">
            <h2 class="text-center mb-4 fw-bold" style="color: #444;">Register Account</h2>

            {{-- Success message --}}
            @if (session('status'))
                <div class="alert alert-success text-center">
                    {{ session('status') }}
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Name</label>
                    <input type="text" name="name" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Enter your name" required>
                    @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Enter your email" required>
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Create password" required>
                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Confirm password" required>
                </div>

                {{-- Forgot Password Link --}}
                <div class="mb-3 text-center">
                    <a href="{{ route('password.request') }}" class="text-decoration-none fw-semibold">
                        Forgot Password?
                    </a>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 shadow">Register</button>
                </div>

                <p class="text-center mt-4 mb-0">
                    Already have an account? 
                    <a href="{{ route('login.form') }}" class="fw-bold text-decoration-none">Login</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
