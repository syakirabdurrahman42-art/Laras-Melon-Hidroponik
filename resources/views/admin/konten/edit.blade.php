@extends('layouts.panel')
@section('title', 'Ubah Konten')
@section('content')
<form class="card" method="POST" action="{{ route('admin.konten.update', $item) }}" enctype="multipart/form-data">
    @csrf @method('PUT')
    <label>Judul*<input name="judul" value="{{ old('judul', $item->judul) }}" maxlength="150" required></label>
    <label>Isi*<textarea name="isi" rows="10" required>{{ old('isi', $item->isi) }}</textarea></label>
    @if ($item->kunci === 'misi')<p class="muted small">Tulis satu misi per baris.</p>@endif
    @if ($item->gambar)<img class="cover" src="{{ asset('storage/'.$item->gambar) }}" alt="Gambar saat ini">@endif
    <label>Gambar (opsional, maks 2 MB)<input type="file" name="gambar" accept="image/*"></label>
    <button class="btn btn-block">Simpan</button>
</form>
@endsection
