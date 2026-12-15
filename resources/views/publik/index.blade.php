@extends('layouts.publik')
@section('title', 'Beranda')
@section('content')
<section class="hero">
    <div class="wrap">
        <div>
            <span class="tag">Melon Hidroponik Banyumas</span>
            <h1>Manisnya melon, <em>dirawat sepenuh hati.</em></h1>
            <p>{{ $konten->get('beranda')->isi ?? '' }}</p>
            <div class="aksi">
                <a class="btn btn-lime" href="{{ route('publik.hubungi') }}">Hubungi Pemilik →</a>
                <a class="btn btn-glass" href="{{ route('publik.tentang') }}">Kenali Kebun Kami</a>
            </div>
        </div>
        <div class="orb" aria-hidden="true">
            <div class="melon"></div>
            <div class="chip chip-a">Metode<b>Hidroponik</b></div>
            <div class="chip chip-b">Lokasi<b>Karanglewas</b></div>
        </div>
    </div>
</section>

<section class="blok">
    <div class="wrap">
        <div class="judul muncul">
            <span class="tag">Proses Budidaya</span>
            <h2>Dari benih sampai panen</h2>
            <p class="muted">Setiap tahap dijalankan dan dicatat agar kualitas buah tetap terjaga.</p>
        </div>
        <div class="grid g3">
            @foreach ([
                ['Persiapan Instalasi', 'Greenhouse dan instalasi hidroponik disiapkan sebelum musim tanam.'],
                ['Penyemaian Benih', 'Benih disemai hingga menjadi bibit yang siap dipindahkan.'],
                ['Penanaman', 'Bibit dipindahkan ke media tanam hidroponik.'],
                ['Pengelolaan Nutrisi', 'pH, PPM, dan larutan nutrisi dipantau secara teratur.'],
                ['Pemeliharaan', 'Tanaman dirawat dan diperiksa sesuai jadwal kegiatan.'],
                ['Panen', 'Buah dipetik lalu dicatat jumlah, berat, dan kualitasnya.'],
            ] as [$nama, $isi])
                <article class="card muncul">
                    <span class="no">{{ $loop->iteration }}</span>
                    <h3>{{ $nama }}</h3>
                    <p class="muted">{{ $isi }}</p>
                </article>
            @endforeach
        </div>
    </div>
</section>

<section class="blok gelap">
    <div class="wrap">
        <div class="judul muncul">
            <span class="tag">Terbuka untuk Anda</span>
            <h2>Datang, belajar, dan bekerja sama</h2>
        </div>
        <div class="grid g3">
            <a class="card muncul" href="{{ route('publik.hubungi') }}"><h3>Penelitian & PKL</h3><p class="muted">Ajukan permohonan untuk belajar langsung di kebun.</p></a>
            <a class="card muncul" href="{{ route('publik.hubungi') }}"><h3>Kunjungan</h3><p class="muted">Rencanakan kunjungan untuk melihat budidaya hidroponik.</p></a>
            <a class="card muncul" href="{{ route('publik.hubungi') }}"><h3>Pembelian</h3><p class="muted">Tanyakan ketersediaan melon langsung kepada pemilik.</p></a>
        </div>
    </div>
</section>

<section class="blok">
    <div class="wrap">
        <div class="cta muncul">
            <h2>Ada yang ingin ditanyakan?</h2>
            <p>{{ $konten->get('kontak')->isi ?? '' }}</p>
            <a class="btn btn-dark" href="{{ route('publik.hubungi') }}">Kirim Pesan</a>
        </div>
    </div>
</section>
@endsection
