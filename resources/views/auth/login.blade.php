<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Admin Login · TW Notice Board</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tw-admin.css') }}">
</head>
<body class="auth-body">
    <div class="auth-card">
        <div class="brand centered">
            <div class="brand-mark large" aria-hidden="true"></div>
            <div>
                <strong>Technology Wisdom</strong>
                <span>Notice Board Admin</span>
            </div>
        </div>

        <h1>Sign in</h1>
        <p class="muted">Manage announcements for the office display.</p>

        @if ($errors->any())
            <div class="alert error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.store') }}" class="stack">
            @csrf
            <label>
                Email
                <input type="email" name="email" value="{{ old('email', 'admin@technologywisdom.com') }}" required autofocus>
            </label>
            <label>
                Password
                <input type="password" name="password" required>
            </label>
            <label class="checkbox">
                <input type="checkbox" name="remember">
                Remember me
            </label>
            <button type="submit" class="btn primary full">Sign in</button>
        </form>

        <p class="hint">Default: admin@technologywisdom.com / password</p>
        <p class="hint"><a href="{{ route('board.show') }}">View public board</a></p>
    </div>
</body>
</html>
