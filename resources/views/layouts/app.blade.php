<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="description" content="PT Aubiz Digital Solusi - mitra solusi digital untuk bisnis Anda.">
    <title>@yield('title', 'Beranda') | Anubiz Digital</title>
    <link rel="stylesheet" href="{{ asset('assets/bootstrap/css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/style.css') }}">
</head>
<body class="d-flex flex-column min-vh-100">

<div class="topbar d-none d-lg-block"><div class="container d-flex justify-content-between">
    <span>Senin - Jumat, 08.00 - 17.00 WIB</span>
    <span>087840056800 &nbsp;|&nbsp; info@rahmansyah.muhammadnoor</span>
</div></div>

<nav class="navbar navbar-expand-lg navbar-dark site-nav sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}"><span class="brand-mark">N</span>Anubiz Digital</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu"><span class="navbar-toggler-icon"></span></button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav ms-auto align-items-lg-center">
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">Tentang</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('services.*') ? 'active' : '' }}" href="{{ route('services.index') }}">Layanan</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('articles.*') ? 'active' : '' }}" href="{{ route('articles.index') }}">Artikel</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('galleries.*') ? 'active' : '' }}" href="{{ route('galleries.index') }}">Galeri</a></li>
                <li class="nav-item"><a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">Kontak</a></li>
                <li class="nav-item ms-lg-2"><a class="btn btn-brand btn-sm" href="{{ route('contact') }}">Konsultasi Gratis</a></li>
                @guest
                    <li class="nav-item ms-lg-2"><a class="btn btn-outline-light btn-sm" href="{{ route('login') }}">Login</a></li>
                @endguest
                @auth
                    <li class="nav-item ms-lg-2"><a class="btn btn-brand btn-sm" href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="nav-item ms-lg-2">
                        <form method="POST" action="{{ route('logout') }}" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-light btn-sm">Logout</button>
                        </form>
                    </li>
                @endauth
            </ul>
        </div>
    </div>
</nav>

<main class="flex-grow-1">@yield('content')</main>

<footer class="site-footer mt-5">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-5">
                <h6><span class="brand-mark">N</span>Anubiz Digital</h6>
                <p>Mitra transformasi digital untuk bisnis di seluruh Indonesia. Dari website hingga sistem enterprise.</p>
            </div>
            <div class="col-6 col-lg-3">
                <h6>Menu</h6>
                <ul class="list-unstyled">
                    <li><a href="{{ route('home') }}">Beranda</a></li>
                    <li><a href="{{ route('about') }}">Tentang</a></li>
                    <li><a href="{{ route('services.index') }}">Layanan</a></li>
                    <li><a href="{{ route('articles.index') }}">Artikel</a></li>
                    <li><a href="{{ route('galleries.index') }}">Galeri</a></li>
                    <li><a href="{{ route('contact') }}">Kontak</a></li>
                </ul>
            </div>
            <div class="col-6 col-lg-4">
                <h6>Kontak</h6>
                <ul class="list-unstyled">
                    <li>Jl. Pajajaran No. 10, Bogor</li>
                    <li>087840056800</li>
                    <li>info@rahmansyah.muhammadnoor</li>
                </ul>
            </div>
        </div>
        <div class="copy text-center">&copy; {{ date('Y') }} PT Anubiz Digital Solusi. Hak cipta dilindungi.</div>
    </div>
</footer>

<script src="{{ asset('assets/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
</body>
</html>
