<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', $title ?? 'Repository Inaba')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <style>
        .topbar-navy { background-color: #0c2847; }
        .info-card { border-radius: 14px; border: 1px solid #e5e7eb; }
        .info-card .card-title { color: #0d4a80; font-weight: 600; }
        main a:not(.btn):not(.nav-link):not(.dropdown-item):not(.page-link),
        footer a:not(.btn) { color: #0c2847; }
        main a:not(.btn):not(.nav-link):not(.dropdown-item):not(.page-link):hover,
        footer a:not(.btn):hover { color: #123d6b; }
        .page-link { color: #0c2847; }
        .page-link:hover { color: #123d6b; }
        .page-item.active .page-link {
            background-color: #0c2847;
            border-color: #0c2847;
        }
        .dropdown-item:active,
        .dropdown-item.active {
            background-color: #0c2847;
            color: #fff;
        }
        .btn-outline-primary {
            --bs-btn-color: #0c2847;
            --bs-btn-border-color: #0c2847;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #0c2847;
            --bs-btn-hover-border-color: #0c2847;
            --bs-btn-focus-shadow-rgb: 12, 40, 71;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #0c2847;
            --bs-btn-active-border-color: #0c2847;
            --bs-btn-disabled-color: #0c2847;
            --bs-btn-disabled-bg: transparent;
            --bs-btn-disabled-border-color: #0c2847;
        }
        .btn-primary {
            --bs-btn-color: #fff;
            --bs-btn-bg: #0c2847;
            --bs-btn-border-color: #0c2847;
            --bs-btn-hover-color: #fff;
            --bs-btn-hover-bg: #123d6b;
            --bs-btn-hover-border-color: #123d6b;
            --bs-btn-focus-shadow-rgb: 12, 40, 71;
            --bs-btn-active-color: #fff;
            --bs-btn-active-bg: #0a223c;
            --bs-btn-active-border-color: #0a223c;
            --bs-btn-disabled-color: #fff;
            --bs-btn-disabled-bg: #0c2847;
            --bs-btn-disabled-border-color: #0c2847;
        }
    </style>
    @yield('head')
</head>
<body class="bg-light d-flex flex-column min-vh-100">
@php
    $navUnitSlug = \App\Models\Unit::query()->value('slug');
    $navAuthorSlug = \App\Models\Person::query()->value('slug');
    $navSubjectSlug = \App\Models\Subject::query()->value('slug');
@endphp
<nav class="navbar navbar-expand-lg navbar-dark topbar-navy shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-semibold" href="{{ route('home') }}">INABA Repository</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#topbarMenu" aria-controls="topbarMenu" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="topbarMenu">
            <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">About</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle {{ request()->routeIs('browse.*') ? 'active' : '' }}" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        Browse
                    </a>
                    <ul class="dropdown-menu">
                        <li><a class="dropdown-item" href="{{ route('browse.year', now()->year) }}">Browse by Year</a></li>
                        <li><a class="dropdown-item {{ $navUnitSlug ? '' : 'disabled' }}" href="{{ $navUnitSlug ? route('browse.unit', $navUnitSlug) : '#' }}">Browse by Unit</a></li>
                        <li><a class="dropdown-item {{ $navAuthorSlug ? '' : 'disabled' }}" href="{{ $navAuthorSlug ? route('browse.author', $navAuthorSlug) : '#' }}">Browse by Author</a></li>
                        <li><a class="dropdown-item {{ $navSubjectSlug ? '' : 'disabled' }}" href="{{ $navSubjectSlug ? route('browse.subject', $navSubjectSlug) : '#' }}">Browse by Subject</a></li>
                    </ul>
                </li>
            </ul>
            <div class="d-flex align-items-center gap-2">
                <a class="btn btn-sm btn-outline-light" href="{{ route('search.index') }}">Search</a>
                @auth
                    <a class="btn btn-sm btn-light" href="{{ route('dashboard.index') }}">Dashboard</a>
                    <form method="post" action="{{ route('logout') }}">
                        @csrf
                        <button class="btn btn-sm btn-outline-light" type="submit">Logout</button>
                    </form>
                @else
                    <a class="btn btn-sm btn-light" href="{{ route('login') }}">Login</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

<main class="container py-4 flex-grow-1">
    @yield('content')
</main>

<footer class="bg-white border-top mt-auto">
    <div class="container py-3 d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-2">
        <small class="text-muted">&copy; {{ date('Y') }} INABA Repository. All rights reserved.</small>
        <div class="d-flex gap-3">
            <a class="small text-decoration-none" href="{{ route('oai') }}?verb=Identify">OAI-PMH</a>
            <a class="small text-decoration-none" href="{{ route('sitemap.index') }}">Sitemap</a>
            <a class="small text-decoration-none" href="{{ route('about') }}">About</a>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>
</html>
