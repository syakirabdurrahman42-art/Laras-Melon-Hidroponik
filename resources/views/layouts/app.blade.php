<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2E7D32">
    <title>@yield('title', 'Beranda') · Lara's Melon Hidroponik</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="publik">
    <header class="topbar">
        <a class="brand" href="{{ Route::has('publik.index') ? route('publik.index') : url('/') }}"><span class="brand-logo" aria-hidden="true">🍈</span> Lara's Melon</a>
        @auth
            <a class="btn btn-sm btn-light" href="{{ Route::has('panel.dashboard') ? route('panel.dashboard') : url('/login') }}">Panel</a>
        @else
            <a class="btn btn-sm btn-light" href="{{ Route::has('login') ? route('login') : url('/login') }}">Masuk</a>
        @endauth
    </header>

    <main class="container">
        @include('layouts.flash')
        @yield('content')
    </main>

    <nav class="bottom-nav" aria-label="Menu publik">
        @if (Route::has('publik.index'))<a href="{{ route('publik.index') }}" @if(request()->routeIs('publik.index')) aria-current="page" @endif><span aria-hidden="true">🏠</span>Beranda</a>@endif
        @if (Route::has('publik.tentang'))<a href="{{ route('publik.tentang') }}" @if(request()->routeIs('publik.tentang')) aria-current="page" @endif><span aria-hidden="true">🌱</span>Tentang Kami</a>@endif
        @if (Route::has('publik.hubungi'))<a href="{{ route('publik.hubungi') }}" @if(request()->routeIs('publik.hubungi*')) aria-current="page" @endif><span aria-hidden="true">✉️</span>Hubungi</a>@endif
    </nav>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
