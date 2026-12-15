@extends('layouts.panel')
@section('title', 'Notifikasi')
@section('content')
<div class="row-between">
    <h1>Notifikasi Peringatan</h1>
    <form method="POST" action="{{ route('panel.notifikasi.bacaSemua') }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light">Tandai semua dibaca</button></form>
</div>
@forelse ($notifikasi as $n)
    <article class="card item {{ $n->dibaca_at ? '' : 'warn' }}">
        <div class="row-between">
            <strong>{{ $n->jenis === 'monitoring' ? '💧' : '📅' }} {{ $n->judul }}</strong>
            <small class="muted">{{ $n->created_at->diffForHumans() }}</small>
        </div>
        <p>{{ $n->pesan }}</p>
        @unless ($n->dibaca_at)
            <form method="POST" action="{{ route('panel.notifikasi.baca', $n) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light">Tandai dibaca</button></form>
        @endunless
    </article>
@empty
    <div class="card empty">Tidak ada notifikasi baru.</div>
@endforelse
{{ $notifikasi->links() }}
@endsection
