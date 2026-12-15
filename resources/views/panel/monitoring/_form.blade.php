@csrf
<p class="muted small">Batas acuan: pH {{ $acuan['ph_min'] }}–{{ $acuan['ph_max'] }} · PPM {{ $acuan['ppm_min'] }}–{{ $acuan['ppm_max'] }}</p>
<label>Budidaya<select name="budidaya_id"><option value="">— Tidak dikaitkan —</option>@foreach ($daftarBudidaya as $b)<option value="{{ $b->id }}" @selected(old('budidaya_id', $item->budidaya_id) == $b->id)>{{ $b->label() }}</option>@endforeach</select></label>
<label>Waktu Pengukuran*<input type="datetime-local" name="waktu_ukur" value="{{ old('waktu_ukur', $item->waktu_ukur?->format('Y-m-d\TH:i')) }}" required></label>
<div class="grid-2">
    <label>Nilai pH*<input type="number" step="0.01" min="0" max="14" name="ph" value="{{ old('ph', $item->ph) }}" inputmode="decimal" required></label>
    <label>Nilai PPM/TDS*<input type="number" min="0" max="5000" name="ppm" value="{{ old('ppm', $item->ppm) }}" inputmode="numeric" required></label>
</div>
<label>Catatan Kondisi<textarea name="catatan" rows="3" placeholder="Contoh: air keruh, pompa mati 1 jam...">{{ old('catatan', $item->catatan) }}</textarea></label>
<button class="btn btn-block">Simpan</button>
