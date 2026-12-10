@extends('layouts.panel')
@section('title', 'Konten Publik')
@section('content')
<h1>Konten Halaman Publik</h1>
<p class="muted small">Konten ini tampil di Dashboard Publik dan halaman Tentang Kami untuk Masyarakat.</p>
@foreach ($konten as $k)
    <article class="card item">
        <div class="row-between"><strong>{{ $k->judul }}</strong><small class="muted">{{ $k->kunci }}</small></div>
        <p class="clamp">{{ $k->isi }}</p>
        <a class="btn btn-sm btn-light" href="{{ route('admin.konten.edit', $k) }}">Ubah</a>
    </article>
@endforeach
<a class="btn btn-light btn-block" href="{{ Route::has('publik.index') ? route('publik.index') : url('/') }}" target="_blank">Lihat Halaman Publik ↗</a>
@endsection
