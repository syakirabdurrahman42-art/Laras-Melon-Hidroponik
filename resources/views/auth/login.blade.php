@extends('layouts.app')
@section('title', 'Masuk')
@section('content')
<section class="card auth-card">
    <div class="auth-logo" aria-hidden="true">🍈</div>
    <h1>Masuk ke Panel</h1>
    <p class="muted">Khusus Pengelola dan Admin Lara's Melon Hidroponik.</p>
    <form method="POST" action="{{ route('login.store') }}">
        @csrf
        <label>Username atau Email
            <input name="username" value="{{ old('username') }}" autocomplete="username" required autofocus>
        </label>
        <label>Kata Sandi
            <input type="password" name="password" autocomplete="current-password" required>
        </label>
        <label class="check"><input type="checkbox" name="remember" value="1"> Ingat saya</label>
        <button class="btn btn-block">Masuk</button>
    </form>
    <p class="muted small">Belum punya akun? Akun dibuatkan oleh Admin. Hubungi Admin untuk didaftarkan.</p>
</section>
@endsection
