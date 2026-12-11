@extends('layouts.panel')
@section('title', 'Detail Pesan')
@section('content')
@php($wa = preg_replace('/\D/', '', $item->kontak))
<section class="card">
    <div class="row-between"><h1>{{ $item->nama }}</h1><span class="pill">{{ $item->keperluan }}</span></div>
    <dl class="meta">
        <div><dt>Instansi</dt><dd>{{ $item->instansi ?? '-' }}</dd></div>
        <div><dt>Kontak</dt><dd>{{ $item->kontak }}</dd></div>
        <div><dt>Dikirim</dt><dd>{{ $item->created_at->translatedFormat('d M Y, H:i') }}</dd></div>
        <div><dt>Status</dt><dd>{{ $item->statusLabel() }}</dd></div>
    </dl>
    <p>{!! nl2br(e($item->isi)) !!}</p>
    <div class="actions">
        @if (str_contains($item->kontak, '@'))
            <a class="btn btn-sm" href="mailto:{{ $item->kontak }}">Balas via Email</a>
        @else
            <a class="btn btn-sm" href="https://wa.me/{{ str_starts_with($wa, '0') ? '62'.substr($wa, 1) : $wa }}" target="_blank" rel="noopener">Balas via WhatsApp</a>
        @endif
        @if ($item->status !== 'selesai')
            <form method="POST" action="{{ route('panel.pesan.selesai', $item) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light">✓ Tandai selesai</button></form>
        @endif
        <form method="POST" action="{{ route('panel.pesan.destroy', $item) }}" data-confirm="Hapus pesan dari {{ $item->nama }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
    </div>
</section>
<a class="link" href="{{ route('panel.pesan.index') }}">‹ Kembali ke Pesan Masuk</a>
@endsection
