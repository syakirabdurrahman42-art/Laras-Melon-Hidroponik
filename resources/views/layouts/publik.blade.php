<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Beranda') · Lara's Melon Hidroponik</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/publik.css') }}">
</head>
<body>
    @php
        $menu = ['publik.index' => 'Beranda', 'publik.tentang' => 'Tentang Kami', 'publik.hubungi' => 'Hubungi'];
    @endphp
    <header class="nav">
        <div class="wrap">
            <a class="logo" href="{{ route('publik.index') }}"><i></i> Lara's Melon</a>
            <nav class="menu-web">
                @foreach ($menu as $rute => $label)
                    <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif>{{ $label }}</a>
                @endforeach
            </nav>
            <a class="btn btn-dark" href="{{ Route::has('login') ? route('login') : url('/login') }}">Masuk</a>
        </div>
        <nav class="menu-hp">
            @foreach ($menu as $rute => $label)
                <a href="{{ route($rute) }}" @if (request()->routeIs($rute)) aria-current="page" @endif>{{ $label }}</a>
            @endforeach
        </nav>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <div class="wrap">
            <strong>Lara's Melon Hidroponik</strong>
            {{ $konten->get('kontak')->isi ?? '' }}
        </div>
    </footer>

    <script>
        document.documentElement.classList.add('js');
        const pengamat = new IntersectionObserver(list => list.forEach(e => {
            if (e.isIntersecting) { e.target.classList.add('tampil'); pengamat.unobserve(e.target); }
        }), { threshold: .12 });
        document.querySelectorAll('.muncul').forEach(el => pengamat.observe(el));
    </script>
</body>
</html>
