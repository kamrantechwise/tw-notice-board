<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Admin') · TW Notice Board</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/tw-admin.css') }}">
</head>
<body class="admin-body">
<div class="d-flex min-vh-100">
    <aside class="admin-sidebar p-3">
        <div class="mb-4">
            <img src="{{ asset('images/tw-logo.png') }}" alt="Technology Wisdom" class="admin-logo">
            <div class="text-white-50 small mt-2 px-1">TW Notice Board</div>
        </div>
        <nav class="nav flex-column gap-1">
            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a>
            <a class="nav-link {{ request()->routeIs('admin.sections.*') ? 'active' : '' }}" href="{{ route('admin.sections.index') }}"><i class="bi bi-grid-3x3-gap me-2"></i>TV Cards</a>
            <a class="nav-link {{ request()->routeIs('admin.items.*') ? 'active' : '' }}" href="{{ route('admin.items.index') }}"><i class="bi bi-card-text me-2"></i>Card Content</a>
            <a class="nav-link {{ request()->routeIs('admin.banner.*') ? 'active' : '' }}" href="{{ route('admin.banner.edit') }}"><i class="bi bi-exclamation-triangle me-2"></i>Urgent Banner</a>
            <a class="nav-link {{ request()->routeIs('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.edit') }}"><i class="bi bi-gear me-2"></i>Settings</a>
            <a class="nav-link" href="{{ route('board.show') }}" target="_blank"><i class="bi bi-tv me-2"></i>Open TV Board</a>
        </nav>
        <form method="POST" action="{{ route('logout') }}" class="mt-auto pt-4">
            @csrf
            <button class="btn btn-outline-light w-100 btn-sm">Sign out</button>
        </form>
    </aside>

    <main class="flex-grow-1 p-4">
        <div class="d-flex justify-content-between align-items-start mb-4 gap-3 flex-wrap">
            <div>
                <h1 class="h3 mb-1 text-tw-deep">@yield('title')</h1>
                @hasSection('subtitle')
                    <p class="text-secondary mb-0">@yield('subtitle')</p>
                @endif
            </div>
            <div>@yield('actions')</div>
        </div>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
