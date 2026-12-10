@extends('layouts.panel')
@section('title', 'Riwayat Budidaya')
@section('content')
<section class="card">
    <div class="row-between"><h1>{{ $item->varietas }}</h1><span class="pill">{{ ucfirst($item->tahap) }}</span></div>
    <p class="muted">{{ $item->kode }} · semai {{ $item->tanggal_semai->format('d-m-Y') }} · tanam {{ $item->tanggal_tanam?->format('d-m-Y') ?? '-' }}</p>
    <p>{{ $item->perkembangan ?? 'Belum ada catatan perkembangan.' }}</p>
    <a class="btn btn-sm btn-light" href="{{ route('panel.budidaya.edit', $item) }}">Ubah data</a>
</section>
<section class="card">
    <h2>Riwayat Monitoring</h2>
    <div class="table-scroll"><table>
        <tr><th>Waktu</th><th>pH</th><th>PPM</th><th>Status</th></tr>
        @forelse ($item->monitoring as $m)
            <tr><td>{{ $m->waktu_ukur->format('d-m H:i') }}</td><td>{{ $m->ph }}</td><td>{{ $m->ppm }}</td><td><span class="pill {{ $m->status }}">{{ $m->status }}</span></td></tr>
        @empty
            <tr><td colspan="4" class="empty">Belum ada data.</td></tr>
        @endforelse
    </table></div>
</section>
<section class="card">
    <h2>Riwayat Panen</h2>
    <div class="table-scroll"><table>
        <tr><th>Tanggal</th><th>Buah</th><th>Berat</th><th>Kualitas</th></tr>
        @forelse ($item->panen as $p)
            <tr><td>{{ $p->tanggal_panen->format('d-m-Y') }}</td><td>{{ $p->jumlah_buah }}</td><td>{{ $p->berat_total_kg }} kg</td><td>{{ $p->kualitas }}</td></tr>
        @empty
            <tr><td colspan="4" class="empty">Belum ada data.</td></tr>
        @endforelse
    </table></div>
</section>
@endsection
