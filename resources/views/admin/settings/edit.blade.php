@extends('layouts.panel')
@section('title', 'Settings')
@section('content')
<h1>Pengaturan Sistem</h1>
<form class="card" method="POST" action="{{ route('admin.settings.update') }}">
    @csrf @method('PUT')
    <h2>Batas Acuan Monitoring</h2>
    <p class="muted small">Nilai di luar batas ini akan memunculkan notifikasi peringatan.</p>
    <div class="grid-2">
        <label>pH Minimum<input type="number" step="0.1" min="0" max="14" name="ph_min" value="{{ old('ph_min', $pengaturan['ph_min']->nilai ?? 5.5) }}" required></label>
        <label>pH Maksimum<input type="number" step="0.1" min="0" max="14" name="ph_max" value="{{ old('ph_max', $pengaturan['ph_max']->nilai ?? 6.5) }}" required></label>
        <label>PPM Minimum<input type="number" min="0" name="ppm_min" value="{{ old('ppm_min', $pengaturan['ppm_min']->nilai ?? 800) }}" required></label>
        <label>PPM Maksimum<input type="number" min="0" name="ppm_max" value="{{ old('ppm_max', $pengaturan['ppm_max']->nilai ?? 1800) }}" required></label>
    </div>
    <h2>Pengingat Jadwal</h2>
    <label>Ingatkan berapa hari sebelum kegiatan<input type="number" min="0" max="14" name="hari_pengingat" value="{{ old('hari_pengingat', $pengaturan['hari_pengingat']->nilai ?? 2) }}" required></label>
    <button class="btn btn-block">Simpan Pengaturan</button>
</form>
@endsection
