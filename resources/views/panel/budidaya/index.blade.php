@extends('layouts.panel')
@section('title', 'Data Budidaya')
@section('content')
<div class="row-between">
    <h1>Data Budidaya</h1>
    <a class="btn btn-sm" href="{{ route('panel.budidaya.create') }}">+ Tambah</a>
</div>
<form class="card filter" method="GET">
    <input name="q" value="{{ request('q') }}" placeholder="Cari kode atau varietas">
    <select name="tahap"><option value="">Semua tahap</option>@foreach ($tahap as $t)<option value="{{ $t }}" @selected(request('tahap') === $t)>{{ ucfirst($t) }}</option>@endforeach</select>
    <button class="btn btn-sm">Cari</button>
</form>

@forelse ($budidaya as $b)
    <article class="card item">
        <div class="row-between">
            <div><strong>{{ $b->varietas }}</strong><small class="muted"> · {{ $b->kode }}</small></div>
            <span class="pill">{{ ucfirst($b->tahap) }}</span>
        </div>
        <dl class="meta">
            <div><dt>Semai</dt><dd>{{ $b->tanggal_semai->format('d-m-Y') }}</dd></div>
            <div><dt>Tanam</dt><dd>{{ $b->tanggal_tanam?->format('d-m-Y') ?? '-' }}</dd></div>
            <div><dt>Bibit</dt><dd>{{ $b->bibit_lolos_seleksi ?? '-' }}/{{ $b->jumlah_bibit }}</dd></div>
        </dl>
        <div class="actions">
            <a class="btn btn-sm btn-light" href="{{ route('panel.budidaya.show', $b) }}">Riwayat</a>
            <a class="btn btn-sm btn-light" href="{{ route('panel.budidaya.edit', $b) }}">Ubah</a>
            <form method="POST" action="{{ route('panel.budidaya.destroy', $b) }}" data-confirm="Hapus data budidaya {{ $b->kode }}?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </div>
    </article>
@empty
    <div class="card empty">Belum ada data budidaya.</div>
@endforelse
{{ $budidaya->links() }}
@endsection
