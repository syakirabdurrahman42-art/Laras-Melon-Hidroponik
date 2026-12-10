@extends('layouts.panel')
@section('title', 'Data Panen')
@section('content')
<div class="row-between">
    <h1>Data Panen</h1>
    <a class="btn btn-sm" href="{{ route('panel.panen.create') }}">+ Tambah</a>
</div>
<form class="card filter" method="GET">
    <select name="budidaya_id"><option value="">Semua budidaya</option>@foreach ($daftarBudidaya as $b)<option value="{{ $b->id }}" @selected(request('budidaya_id') == $b->id)>{{ $b->label() }}</option>@endforeach</select>
    <select name="kualitas"><option value="">Semua kualitas</option>@foreach ($kualitas as $k => $label)<option value="{{ $k }}" @selected(request('kualitas') === $k)>{{ $label }}</option>@endforeach</select>
    <button class="btn btn-sm">Filter</button>
</form>

@forelse ($panen as $p)
    <article class="card item">
        <div class="row-between">
            <strong>{{ $p->tanggal_panen->translatedFormat('d M Y') }}</strong>
            <span class="pill">Kualitas {{ $p->kualitas }}</span>
        </div>
        <div class="stats">
            <div><small>Buah</small><strong>{{ $p->jumlah_buah }}</strong></div>
            <div><small>Berat</small><strong>{{ $p->berat_total_kg }} kg</strong></div>
            <div><small>Brix</small><strong>{{ $p->brix ?? '-' }}</strong></div>
        </div>
        <small class="muted">{{ $p->budidaya?->label() }}{{ $p->keterangan ? ' · '.$p->keterangan : '' }}</small>
        <div class="actions">
            <a class="btn btn-sm btn-light" href="{{ route('panel.panen.edit', $p) }}">Ubah</a>
            <form method="POST" action="{{ route('panel.panen.destroy', $p) }}" data-confirm="Hapus data panen ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </div>
    </article>
@empty
    <div class="card empty">Belum ada data panen.</div>
@endforelse
{{ $panen->links() }}
@endsection
