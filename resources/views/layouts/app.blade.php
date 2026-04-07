<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Alumni Management System')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <div class="container">
        <nav class="navbar">
            <div style="font-weight:700;">Alumni Management</div>
            <div class="nav-links">
                @auth
                    <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">Dashboard</a>
                    <a class="nav-link {{ request()->routeIs('alumni.index') ? 'active' : '' }}" href="{{ route('alumni.index') }}">View Records</a>
                    @if(auth()->user()->isAdmin())
                        <a class="nav-link {{ request()->routeIs('alumni.create') ? 'active' : '' }}" href="{{ route('alumni.create') }}">Add Record</a>
                    @endif
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                    <span class="nav-link" style="color:#666; cursor:default;">
                        {{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})
                    </span>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline;">
                        @csrf
                        <button type="submit" class="nav-link" style="background:none;border:none;cursor:pointer;font-family:inherit;font-size:inherit;color:#dc2626;font-weight:600;">Logout</button>
                    </form>
                @else
                    <a class="nav-link {{ request()->routeIs('login') ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                    <a class="nav-link {{ request()->routeIs('register') ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                @endauth
            </div>
        </nav>

        @yield('content')

        <footer class="footer">
            <p>&copy; 2026 Alumni Management System. All rights reserved.</p>
        </footer>
    </div>
</body>
</html>
