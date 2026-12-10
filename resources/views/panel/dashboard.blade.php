@extends('layouts.panel')
@section('title', 'Dashboard')
@section('content')
<p class="greeting">Halo, <strong>{{ auth()->user()->name }}</strong> 👋</p>

<section class="card highlight">
    <div class="row-between"><h2>Monitoring Terakhir</h2><a class="link" href="{{ Route::has('panel.monitoring.create') ? route('panel.monitoring.create') : '#' }}">+ Catat</a></div>
    @if ($monitoringTerakhir)
        <div class="stats">
            <div><small>pH</small><strong>{{ $monitoringTerakhir->ph }}</strong></div>
            <div><small>PPM/TDS</small><strong>{{ $monitoringTerakhir->ppm }}</strong></div>
            <div><small>Status</small><span class="pill {{ $monitoringTerakhir->status }}">{{ ucfirst($monitoringTerakhir->status) }}</span></div>
        </div>
        <small class="muted">{{ $monitoringTerakhir->waktu_ukur->translatedFormat('d M Y, H:i') }} · {{ $monitoringTerakhir->budidaya?->label() ?? 'Tanpa budidaya' }}</small>
    @else
        <p class="empty">Belum ada data monitoring.</p>
    @endif
</section>

<div class="grid-3">
    <a class="card mini" href="{{ Route::has('panel.budidaya.index') ? route('panel.budidaya.index') : '#' }}"><strong>{{ $budidayaAktif }}</strong><small>Budidaya aktif</small></a>
    <a class="card mini" href="{{ Route::has('panel.panen.index') ? route('panel.panen.index') : '#' }}"><strong>{{ number_format($panenBulanIni, 1, ',', '.') }}</strong><small>kg panen bulan ini</small></a>
    <a class="card mini" href="{{ Route::has('panel.pesan.index') ? route('panel.pesan.index') : '#' }}"><strong>{{ $pesanBaru }}</strong><small>Pesan baru</small></a>
</div>

<section class="card">
    <div class="row-between"><h2>Notifikasi</h2><a class="link" href="{{ Route::has('panel.notifikasi.index') ? route('panel.notifikasi.index') : '#' }}">Semua ›</a></div>
    @forelse ($notifikasiBaru as $n)
        <div class="list-item warn"><strong>{{ $n->judul }}</strong><small>{{ $n->pesan }}</small></div>
    @empty
        <p class="empty">Tidak ada notifikasi baru.</p>
    @endforelse
</section>

<section class="card">
    <div class="row-between"><h2>Jadwal Terdekat</h2><a class="link" href="{{ Route::has('panel.jadwal.index') ? route('panel.jadwal.index') : '#' }}">Kalender ›</a></div>
    @forelse ($jadwalTerdekat as $j)
        <div class="list-item"><strong>{{ $j->jenis_kegiatan }}</strong><small>{{ $j->tanggal->translatedFormat('l, d M Y') }}{{ $j->jam ? ' · '.substr($j->jam, 0, 5) : '' }}</small></div>
    @empty
        <p class="empty">Belum ada jadwal mendatang.</p>
    @endforelse
</section>
@endsection
