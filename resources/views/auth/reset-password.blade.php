@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-center align-items-center vh-100" style="background: #fff;">
    <div class="card shadow-lg border-0" style="width: 420px; border-radius: 20px;">
        <div class="card-body p-5">
            <h3 class="text-center mb-4 fw-bold">Reset Password</h3>

            <form method="POST" action="{{ route('password.update') }}">
                @csrf
                <input type="hidden" name="token" value="{{ $token }}">

                <div class="mb-3">
                    <label class="form-label fw-semibold">Email</label>
                    <input type="email" name="email" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">New Password</label>
                    <input type="password" name="password" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Confirm Password</label>
                    <input type="password" name="password_confirmation" class="form-control rounded-3 shadow-sm" required>
                </div>

                <div class="d-grid">
                    <button type="submit" class="btn btn-success btn-lg rounded-3 shadow">Reset Password</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
