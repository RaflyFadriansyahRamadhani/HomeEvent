<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Home Event') &middot; Home Event</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="@yield('body-class')">
<header class="nav">
    <nav class="nav-inner">
        <a class="nav-brand" href="{{ route('home') }}">Home Event</a>
        <div class="nav-links">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Home</a>
            <a href="{{ route('category') }}" class="{{ request()->routeIs('category') ? 'active' : '' }}">Category</a>
            <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.*') ? 'active' : '' }}">Dashboard</a>
                @endif
                <a href="{{ route('bookmark.index') }}" class="{{ request()->routeIs('bookmark.*') ? 'active' : '' }}">Bookmark</a>
                <span class="nav-user">
                    <span class="avatar">{{ strtoupper(substr(auth()->user()->name, 0, 1)) }}</span>
                    <span class="nav-username">{{ auth()->user()->name }}</span>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="nav-logout">
                    @csrf
                    <button type="submit">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="nav-login {{ request()->routeIs('login') ? 'active' : '' }}">Login</a>
            @endauth
        </div>
    </nav>
</header>

@if (session('status'))
    <div class="flash">{{ session('status') }}</div>
@endif

<main>
    @yield('content')
</main>

<footer class="footer">
    <div class="footer-inner">
        <span class="footer-brand">Home Event</span>
        <span>The home for every event in Indonesia.</span>
        <span class="footer-links">
            <a href="{{ route('home') }}">Home</a>
            <a href="{{ route('category') }}">Category</a>
            <a href="{{ route('artikel.index') }}">Artikel</a>
            <a href="{{ route('about') }}">About Us</a>
        </span>
    </div>
</footer>
</body>
</html>
