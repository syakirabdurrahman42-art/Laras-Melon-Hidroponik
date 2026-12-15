@extends('layouts.app')
@section('title', 'Akses Ditolak')
@section('content')
<section class="card empty">
    <h1>403 · Akses ditolak</h1>
    <p>{{ $exception->getMessage() ?: 'Anda tidak memiliki hak akses untuk halaman ini.' }}</p>
    <a class="btn" href="{{ url('/') }}">Kembali ke Beranda</a>
</section>
@endsection
