@extends('layouts.panel')
@section('title', 'Monitoring')
@section('content')
<div class="row-between">
    <h1>Monitoring pH &amp; PPM</h1>
    <a class="btn btn-sm" href="{{ route('panel.monitoring.create') }}">+ Catat</a>
</div>
<p class="muted small">Batas acuan: pH {{ $acuan['ph_min'] }}–{{ $acuan['ph_max'] }} · PPM {{ $acuan['ppm_min'] }}–{{ $acuan['ppm_max'] }}</p>
<form class="card filter" method="GET">
    <select name="budidaya_id"><option value="">Semua budidaya</option>@foreach ($daftarBudidaya as $b)<option value="{{ $b->id }}" @selected(request('budidaya_id') == $b->id)>{{ $b->label() }}</option>@endforeach</select>
    <select name="status"><option value="">Semua status</option><option value="normal" @selected(request('status') === 'normal')>Normal</option><option value="peringatan" @selected(request('status') === 'peringatan')>Peringatan</option></select>
    <button class="btn btn-sm">Filter</button>
</form>

@forelse ($monitoring as $m)
    <article class="card item {{ $m->status === 'peringatan' ? 'warn' : '' }}">
        <div class="row-between">
            <strong>{{ $m->waktu_ukur->translatedFormat('d M Y, H:i') }}</strong>
            <span class="pill {{ $m->status }}">{{ ucfirst($m->status) }}</span>
        </div>
        <div class="stats">
            <div><small>pH</small><strong>{{ $m->ph }}</strong></div>
            <div><small>PPM/TDS</small><strong>{{ $m->ppm }}</strong></div>
        </div>
        <small class="muted">{{ $m->budidaya?->label() ?? 'Tanpa budidaya' }}{{ $m->catatan ? ' · '.$m->catatan : '' }}</small>
        <div class="actions">
            <a class="btn btn-sm btn-light" href="{{ route('panel.monitoring.edit', $m) }}">Ubah</a>
            <form method="POST" action="{{ route('panel.monitoring.destroy', $m) }}" data-confirm="Hapus data monitoring ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
        </div>
    </article>
@empty
    <div class="card empty">Belum ada data monitoring.</div>
@endforelse
{{ $monitoring->links() }}
@endsection
