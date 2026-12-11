<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#2E7D32">
    <title>@yield('title', 'Dashboard') · Panel Lara's Melon</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body class="panel">
    <header class="topbar">
        <details class="menu">
            <summary aria-label="Buka menu">☰</summary>
            <nav class="menu-list" aria-label="Menu lengkap">
                <div class="menu-user">{{ auth()->user()->name }}<small>{{ auth()->user()->roleLabel() }}</small></div>
                @if (Route::has('panel.dashboard'))<a href="{{ route('panel.dashboard') }}">🏠 Dashboard</a>@endif
                @if (Route::has('panel.budidaya.index'))<a href="{{ route('panel.budidaya.index') }}">🌱 Data Budidaya</a>@endif
                @if (Route::has('panel.monitoring.index'))<a href="{{ route('panel.monitoring.index') }}">💧 Monitoring pH &amp; PPM</a>@endif
                @if (Route::has('panel.panen.index'))<a href="{{ route('panel.panen.index') }}">🍈 Data Panen</a>@endif
                @if (Route::has('panel.jadwal.index'))<a href="{{ route('panel.jadwal.index') }}">📅 Kalender Penjadwalan</a>@endif
                @if (Route::has('panel.notifikasi.index'))<a href="{{ route('panel.notifikasi.index') }}">🔔 Notifikasi @if(($jumlahNotifikasi ?? 0) > 0)<span class="badge">{{ $jumlahNotifikasi }}</span>@endif</a>@endif
                @if (Route::has('panel.laporan.index'))<a href="{{ route('panel.laporan.index') }}">📊 Laporan &amp; Riwayat</a>@endif
                @if (Route::has('panel.pesan.index'))<a href="{{ route('panel.pesan.index') }}">✉️ Pesan Masuk @if(($jumlahPesan ?? 0) > 0)<span class="badge">{{ $jumlahPesan }}</span>@endif</a>@endif
                @if (auth()->user()->isAdmin())
                    <div class="menu-title">Admin</div>
                    @if (Route::has('admin.akun.index'))<a href="{{ route('admin.akun.index') }}">👤 Kelola Akun Pengguna</a>@endif
                    @if (Route::has('admin.konten.index'))<a href="{{ route('admin.konten.index') }}">📝 Konten Halaman Publik</a>@endif
                    @if (Route::has('admin.settings.edit'))<a href="{{ route('admin.settings.edit') }}">⚙️ Settings</a>@endif
                @endif
                @if (Route::has('publik.index'))<a href="{{ route('publik.index') }}">↗ Lihat Halaman Publik</a>@endif
                <form method="POST" action="{{ route('logout') }}">@csrf<button class="link-danger">Keluar</button></form>
            </nav>
        </details>
        <span class="page-title">@yield('title', 'Dashboard')</span>
        @if (Route::has('panel.notifikasi.index'))<a class="bell" href="{{ route('panel.notifikasi.index') }}" aria-label="Notifikasi">🔔@if(($jumlahNotifikasi ?? 0) > 0)<span class="dot">{{ $jumlahNotifikasi }}</span>@endif</a>@endif
    </header>

    <main class="container">
        @include('layouts.flash')
        @yield('content')
    </main>

    <nav class="bottom-nav" aria-label="Menu utama">
        @if (Route::has('panel.dashboard'))<a href="{{ route('panel.dashboard') }}" @if(request()->routeIs('panel.dashboard')) aria-current="page" @endif><span aria-hidden="true">🏠</span>Beranda</a>@endif
        @if (Route::has('panel.budidaya.index'))<a href="{{ route('panel.budidaya.index') }}" @if(request()->routeIs('panel.budidaya.*')) aria-current="page" @endif><span aria-hidden="true">🌱</span>Budidaya</a>@endif
        @if (Route::has('panel.monitoring.index'))<a href="{{ route('panel.monitoring.index') }}" @if(request()->routeIs('panel.monitoring.*')) aria-current="page" @endif><span aria-hidden="true">💧</span>Monitoring</a>@endif
        @if (Route::has('panel.panen.index'))<a href="{{ route('panel.panen.index') }}" @if(request()->routeIs('panel.panen.*')) aria-current="page" @endif><span aria-hidden="true">🍈</span>Panen</a>@endif
        @if (Route::has('panel.jadwal.index'))<a href="{{ route('panel.jadwal.index') }}" @if(request()->routeIs('panel.jadwal.*')) aria-current="page" @endif><span aria-hidden="true">📅</span>Jadwal</a>@endif
    </nav>
    <script src="{{ asset('js/app.js') }}" defer></script>
</body>
</html>
