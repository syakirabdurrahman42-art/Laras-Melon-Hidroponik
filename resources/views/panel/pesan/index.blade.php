@extends('layouts.panel')
@section('title', 'Pesan Masuk')
@section('content')
<h1>Pesan Masuk</h1>
<form class="card filter" method="GET">
    <select name="status"><option value="">Semua status</option>@foreach ($status as $k => $label)<option value="{{ $k }}" @selected(request('status') === $k)>{{ $label }}</option>@endforeach</select>
    <select name="keperluan"><option value="">Semua keperluan</option>@foreach ($keperluan as $k)<option value="{{ $k }}" @selected(request('keperluan') === $k)>{{ $k }}</option>@endforeach</select>
    <button class="btn btn-sm">Filter</button>
</form>
@forelse ($pesan as $p)
    <a class="card item link-card {{ $p->status === 'belum_dibaca' ? 'unread' : '' }}" href="{{ route('panel.pesan.show', $p) }}">
        <div class="row-between"><strong>{{ $p->nama }}</strong><span class="pill">{{ $p->keperluan }}</span></div>
        <small class="muted">{{ $p->instansi ?? 'Perorangan' }} · {{ $p->created_at->diffForHumans() }} · {{ $p->statusLabel() }}</small>
        <p class="clamp">{{ $p->isi }}</p>
    </a>
@empty
    <div class="card empty">Tidak ada pesan masuk.</div>
@endforelse
{{ $pesan->links() }}
@endsection
