<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · TW Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tw-admin.css') }}">
</head>
<body class="auth-body">
<div class="card shadow-sm auth-card border-0">
    <div class="card-body p-4">
        <div class="text-center mb-4">
            <img src="{{ asset('images/tw-logo.png') }}" alt="Technology Wisdom" class="login-logo mb-3">
            <p class="text-secondary mb-0">Notice Board Admin</p>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger py-2">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}">
            @csrf
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control" value="{{ old('email', 'admin@technologywisdom.com') }}" required autofocus>
            </div>
            <div class="mb-3">
                <label class="form-label">Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>
            <div class="form-check mb-3">
                <input class="form-check-input" type="checkbox" name="remember" id="remember">
                <label class="form-check-label" for="remember">Remember me</label>
            </div>
            <button class="btn btn-tw w-100">Sign in</button>
        </form>
        <p class="small text-secondary text-center mt-3 mb-1">Default: admin@technologywisdom.com / password</p>
        <p class="small text-center mb-0"><a href="{{ route('board.show') }}">View TV board</a></p>
    </div>
</div>
</body>
</html>
