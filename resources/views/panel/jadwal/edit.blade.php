@extends('layouts.panel')
@section('title', 'Ubah Jadwal')
@section('content')
<form class="card" method="POST" action="{{ route('panel.jadwal.update', $item) }}">
    @csrf @method('PUT')
    <div class="grid-2">
        <label>Tanggal*<input type="date" name="tanggal" value="{{ old('tanggal', $item->tanggal->format('Y-m-d')) }}" required></label>
        <label>Jam<input type="time" name="jam" value="{{ old('jam', $item->jam ? substr($item->jam, 0, 5) : '') }}"></label>
    </div>
    <label>Jenis Kegiatan*<select name="jenis_kegiatan" required>@foreach ($jenis as $j)<option value="{{ $j }}" @selected(old('jenis_kegiatan', $item->jenis_kegiatan) === $j)>{{ $j }}</option>@endforeach</select></label>
    <label>Keterangan<textarea name="keterangan" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea></label>
    <button class="btn btn-block">Simpan Perubahan</button>
</form>
@endsection
