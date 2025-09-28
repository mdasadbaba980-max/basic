<h1>Welcome, {{ $user->name }} 🎉</h1>
<p>Your account has been created successfully.</p>
@if(session('success'))
    <div class="alert alert-success text-center" style="width: 50%; margin: 20px auto; border-radius: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.2);">
        {{ session('success') }}
    </div>
@endif
