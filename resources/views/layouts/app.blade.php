<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="SwiftPOS — Tasks for Today Management System">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<a class="skip" href="#main">Skip to content</a>
<header class="topbar">
    <div class="shell nav-inner">
        <a class="brand" href="{{ route('home') }}" aria-label="SwiftPOS home">
            <span class="brand-icon" aria-hidden="true"><svg viewBox="0 0 24 24"><path d="M3 10h18l-2-6H5l-2 6Zm1 0v10h16V10M9 20v-6h6v6M3 10c0 3 4 3 4 0 0 3 5 3 5 0 0 3 5 3 5 0 0 3 4 3 4 0"/></svg></span>
            <span>Swift<b>POS</b><span class="brand-sub">Tasks for today</span></span>
        </a>
        <nav class="nav-links" aria-label="Main navigation">
            <a href="{{ route('home') }}" @if(request()->routeIs('home')) aria-current="page" @endif>Welcome</a>
            <a href="{{ route('tasks.index') }}" @if(request()->routeIs('tasks.index')) aria-current="page" @endif>Task List</a>
            <a href="{{ route('profile') }}" @if(request()->routeIs('profile')) aria-current="page" @endif>Profile</a>
            <a href="{{ route('about') }}" @if(request()->routeIs('about')) aria-current="page" @endif>About</a>
        </nav>
    </div>
</header>
<main id="main" class="shell main">
    @yield('content')
</main>
<footer class="footer"><div class="shell footer-inner"><span><strong>SwiftPOS</strong> &copy; {{ now()->year }} · Developed by {{ config('app.developer') }}</span><span>IT0049 · TSA3 · Laravel</span></div></footer>
</body>
</html>
