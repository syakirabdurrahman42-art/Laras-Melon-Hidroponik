@extends('layouts.panel')
@section('title', 'Daftarkan Akun')
@section('content')
<p class="muted">Admin mendaftarkan akun Pengelola/Pemilik. Setelah disimpan, sampaikan username dan kata sandi awal kepada pemilik akun.</p>
<form class="card" method="POST" action="{{ route('admin.akun.store') }}">
    @include('admin.akun._form')
</form>
@endsection
