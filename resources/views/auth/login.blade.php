@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100" 
     style="background: #fff; overflow: hidden;">
    
    <div class="card border-0 shadow-lg" 
         style="width: 400px; border-radius: 20px; transform: perspective(1000px) rotateX(2deg) rotateY(1deg); transition: all 0.3s ease;">
         
        <div class="card-body p-5">
            <h2 class="text-center mb-4 fw-bold" style="color: #444;">Login</h2>

            <form action="{{ route('login') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email Address</label>
                    <input type="email" name="email" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Enter your email" required>
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control form-control-lg rounded-3 shadow-sm" placeholder="Enter your password" required>
                    @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 shadow">Login</button>
                </div>

                <p class="text-center mt-4 mb-0">
                    Don’t have an account? 
                    <a href="{{ route('register.form') }}" class="fw-bold text-decoration-none">Register</a>
                </p>
            </form>
        </div>
    </div>
</div>
@endsection
