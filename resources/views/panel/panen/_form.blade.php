@csrf
<label>Budidaya*<select name="budidaya_id" required><option value="">Pilih budidaya</option>@foreach ($daftarBudidaya as $b)<option value="{{ $b->id }}" @selected(old('budidaya_id', $item->budidaya_id) == $b->id)>{{ $b->label() }}</option>@endforeach</select></label>
<label>Tanggal Panen*<input type="date" name="tanggal_panen" value="{{ old('tanggal_panen', $item->tanggal_panen?->format('Y-m-d')) }}" required></label>
<div class="grid-2">
    <label>Jumlah Buah*<input type="number" min="1" name="jumlah_buah" value="{{ old('jumlah_buah', $item->jumlah_buah) }}" required></label>
    <label>Berat Total (kg)*<input type="number" step="0.01" min="0.1" name="berat_total_kg" value="{{ old('berat_total_kg', $item->berat_total_kg) }}" required></label>
    <label>Kualitas*<select name="kualitas" required>@foreach ($kualitas as $k => $label)<option value="{{ $k }}" @selected(old('kualitas', $item->kualitas) === $k)>{{ $label }}</option>@endforeach</select></label>
    <label>Kemanisan (°Brix)<input type="number" step="0.1" min="0" max="30" name="brix" value="{{ old('brix', $item->brix) }}"></label>
</div>
<label>Keterangan<textarea name="keterangan" rows="3">{{ old('keterangan', $item->keterangan) }}</textarea></label>
<button class="btn btn-block">Simpan</button>
