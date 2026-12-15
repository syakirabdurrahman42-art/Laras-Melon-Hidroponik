@extends('layouts.panel')
@section('title', 'Laporan')
@section('content')
<h1 class="no-print">Laporan &amp; Riwayat Data</h1>
<form class="card filter no-print" method="GET">
    <label>Kategori<select name="kategori">@foreach ($daftarKategori as $k => $label)<option value="{{ $k }}" @selected($kategori === $k)>{{ $label }}</option>@endforeach</select></label>
    <div class="grid-2">
        <label>Dari<input type="date" name="dari" value="{{ $dari->format('Y-m-d') }}"></label>
        <label>Sampai<input type="date" name="sampai" value="{{ $sampai->format('Y-m-d') }}"></label>
    </div>
    <button class="btn btn-block">Tampilkan</button>
    <div class="grid-2">
        <button class="btn btn-light" name="unduh" value="excel">⬇ Unduh Excel (CSV)</button>
        <button class="btn btn-light" name="unduh" value="pdf">🖨 Tampilan Cetak</button>
    </div>
</form>

<section class="card print-area">
    @if ($cetak)<p class="no-print notice">Tekan <strong>Ctrl + P</strong> untuk mencetak atau menyimpan sebagai PDF.</p>@endif
    <h2>Laporan {{ $daftarKategori[$kategori] }}</h2>
    <p class="muted small">Lara's Melon Hidroponik · {{ $dari->format('d-m-Y') }} s.d. {{ $sampai->format('d-m-Y') }}</p>
    @if (empty($baris))
        <p class="empty">Data tidak ditemukan pada rentang tanggal ini.</p>
    @else
        <div class="table-scroll"><table>
            <tr>@foreach ($kolom as $k)<th>{{ $k }}</th>@endforeach</tr>
            @foreach ($baris as $row)<tr>@foreach ($row as $cell)<td>{{ $cell }}</td>@endforeach</tr>@endforeach
        </table></div>
        <p class="small muted">Jumlah data: {{ count($baris) }}</p>
    @endif
</section>
@endsection
