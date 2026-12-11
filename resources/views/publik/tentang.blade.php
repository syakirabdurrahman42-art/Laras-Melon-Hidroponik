@extends('layouts.publik')
@section('title', 'Tentang Kami')
@section('content')
@php
    $tentang = $konten->get('tentang_kami');
@endphp
<header class="kepala">
    <div class="wrap">
        <span class="tag">Tentang Kami</span>
        <h1>{{ $tentang->judul ?? "Lara's Melon Hidroponik" }}</h1>
        <p>{{ $konten->get('kontak')->isi ?? '' }}</p>
    </div>
</header>

<section class="blok">
    <div class="wrap">
        @if (! $tentang)
            <div class="card">Informasi belum tersedia.</div>
        @else
            @if ($tentang->gambar)
                <img class="cover" src="{{ asset('storage/'.$tentang->gambar) }}" alt="Foto Lara's Melon Hidroponik">
            @endif
            <article class="card muncul" style="margin-bottom:18px">{!! nl2br(e($tentang->isi)) !!}</article>
            <div class="grid g2">
                <article class="card muncul">
                    <span class="no">V</span>
                    <h3>Visi</h3>
                    <p class="muted">{{ $konten->get('visi')->isi ?? '-' }}</p>
                </article>
                <article class="card muncul">
                    <span class="no">M</span>
                    <h3>Misi</h3>
                    <ol class="muted" style="padding-left:20px">
                        @foreach (preg_split('/\r\n|\n/', $konten->get('misi')->isi ?? '') as $misi)
                            @if (trim($misi) !== '')
                                <li>{{ $misi }}</li>
                            @endif
                        @endforeach
                    </ol>
                </article>
            </div>
        @endif
    </div>
</section>
@endsection
