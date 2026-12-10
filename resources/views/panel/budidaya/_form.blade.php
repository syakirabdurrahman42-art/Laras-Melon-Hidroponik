@csrf
<label>Kode Budidaya*<input name="kode" value="{{ old('kode', $item->kode) }}" maxlength="30" placeholder="BDY-2026-03" required></label>
<label>Varietas Melon*<input name="varietas" value="{{ old('varietas', $item->varietas) }}" maxlength="100" placeholder="Golden Aroma" required></label>
<div class="grid-2">
    <label>Tanggal Semai*<input type="date" name="tanggal_semai" value="{{ old('tanggal_semai', $item->tanggal_semai?->format('Y-m-d')) }}" required></label>
    <label>Tanggal Tanam<input type="date" name="tanggal_tanam" value="{{ old('tanggal_tanam', $item->tanggal_tanam?->format('Y-m-d')) }}"></label>
    <label>Jumlah Bibit*<input type="number" min="1" name="jumlah_bibit" value="{{ old('jumlah_bibit', $item->jumlah_bibit) }}" required></label>
    <label>Lolos Seleksi<input type="number" min="0" name="bibit_lolos_seleksi" value="{{ old('bibit_lolos_seleksi', $item->bibit_lolos_seleksi) }}"></label>
</div>
<label>Tahap*<select name="tahap" required>@foreach ($tahap as $t)<option value="{{ $t }}" @selected(old('tahap', $item->tahap ?? 'penyemaian') === $t)>{{ ucfirst($t) }}</option>@endforeach</select></label>
<label>Perkembangan Tanaman<textarea name="perkembangan" rows="4" placeholder="Kondisi daun, bunga, buah, kendala...">{{ old('perkembangan', $item->perkembangan) }}</textarea></label>
<button class="btn btn-block">Simpan</button>
