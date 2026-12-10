@extends('layouts.panel')
@section('title', 'Kalender')
@section('content')
@php
    $mulai = $bulan->copy()->startOfWeek(\Carbon\Carbon::MONDAY);
    $akhir = $bulan->copy()->endOfMonth()->endOfWeek(\Carbon\Carbon::SUNDAY);
@endphp
<section class="card calendar">
    <div class="row-between">
        <a class="btn btn-sm btn-light" href="{{ route('panel.jadwal.index', ['bulan' => $bulan->copy()->subMonth()->format('Y-m')]) }}" aria-label="Bulan sebelumnya">‹</a>
        <h1>{{ $bulan->translatedFormat('F Y') }}</h1>
        <a class="btn btn-sm btn-light" href="{{ route('panel.jadwal.index', ['bulan' => $bulan->copy()->addMonth()->format('Y-m')]) }}" aria-label="Bulan berikutnya">›</a>
    </div>
    <div class="cal-grid">
        @foreach (['Sn', 'Sl', 'Rb', 'Km', 'Jm', 'Sb', 'Mg'] as $h)<span class="cal-head">{{ $h }}</span>@endforeach
        @for ($d = $mulai->copy(); $d->lte($akhir); $d->addDay())
            @php($key = $d->format('Y-m-d'))
            <a href="{{ route('panel.jadwal.index', ['bulan' => $bulan->format('Y-m'), 'tanggal' => $key]) }}"
               class="cal-day {{ $d->month !== $bulan->month ? 'muted' : '' }} {{ $d->isToday() ? 'today' : '' }} {{ $key === $tanggalDipilih ? 'selected' : '' }}">
                {{ $d->day }}@if (isset($perTanggal[$key]))<i class="cal-dot" aria-label="ada jadwal"></i>@endif
            </a>
        @endfor
    </div>
</section>

<section class="card">
    <h2>Tambah Jadwal</h2>
    <form method="POST" action="{{ route('panel.jadwal.store') }}">
        @csrf
        <div class="grid-2">
            <label>Tanggal*<input type="date" name="tanggal" value="{{ old('tanggal', $tanggalDipilih) }}" required></label>
            <label>Jam<input type="time" name="jam" value="{{ old('jam') }}"></label>
        </div>
        <label>Jenis Kegiatan*<select name="jenis_kegiatan" required>@foreach ($jenis as $j)<option value="{{ $j }}" @selected(old('jenis_kegiatan') === $j)>{{ $j }}</option>@endforeach</select></label>
        <label>Keterangan<textarea name="keterangan" rows="2">{{ old('keterangan') }}</textarea></label>
        <button class="btn btn-block">Simpan Jadwal</button>
    </form>
</section>

<section class="card">
    <h2>Jadwal {{ $bulan->translatedFormat('F Y') }}</h2>
    @forelse ($jadwal as $j)
        <div class="list-item {{ $j->selesai ? 'done' : '' }}">
            <div class="row-between">
                <strong>{{ $j->jenis_kegiatan }}</strong>
                <small>{{ $j->tanggal->translatedFormat('D, d M') }}{{ $j->jam ? ' · '.substr($j->jam, 0, 5) : '' }}</small>
            </div>
            @if ($j->keterangan)<small class="muted">{{ $j->keterangan }}</small>@endif
            <div class="actions">
                <form method="POST" action="{{ route('panel.jadwal.toggle', $j) }}">@csrf @method('PATCH')<button class="btn btn-sm btn-light">{{ $j->selesai ? 'Batal selesai' : '✓ Selesai' }}</button></form>
                <a class="btn btn-sm btn-light" href="{{ route('panel.jadwal.edit', $j) }}">Ubah</a>
                <form method="POST" action="{{ route('panel.jadwal.destroy', $j) }}" data-confirm="Hapus jadwal ini?">@csrf @method('DELETE')<button class="btn btn-sm btn-danger">Hapus</button></form>
            </div>
        </div>
    @empty
        <p class="empty">Belum ada jadwal pada bulan ini.</p>
    @endforelse
</section>
@endsection
