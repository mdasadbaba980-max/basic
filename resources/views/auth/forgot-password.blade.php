@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100" style="background: #fff;">
    <div class="card shadow-lg border-0" style="width: 420px; border-radius: 20px;">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold">Forgot Password</h3>

            @if (session('status'))
                <div class="alert alert-success text-center">{{ session('status') }}</div>
            @endif

            <form method="POST" action="{{ route('password.email') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Enter your email</label>
                    <input type="email" name="email" class="form-control rounded-3 shadow-sm" required>
                    @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-primary btn-lg rounded-3 shadow">Send Reset Link</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
