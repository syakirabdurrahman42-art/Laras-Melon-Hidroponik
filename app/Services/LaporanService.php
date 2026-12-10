<?php

namespace App\Services;

use App\Models\Budidaya;
use App\Models\Monitoring;
use App\Models\Panen;
use Illuminate\Support\Carbon;

/** Menyusun data laporan & riwayat (dipakai halaman web dan API). */
class LaporanService
{
    public const KATEGORI = ['monitoring' => 'Monitoring pH & PPM', 'budidaya' => 'Budidaya', 'panen' => 'Panen'];

    /** @return array{0: array<int,string>, 1: array<int,array>} [kolom, baris] */
    public function ambil(string $kategori, Carbon $dari, Carbon $sampai): array
    {
        return match ($kategori) {
            'budidaya' => [
                ['Kode', 'Varietas', 'Tgl Semai', 'Jumlah Bibit', 'Lolos Seleksi', 'Tgl Tanam', 'Tahap'],
                Budidaya::whereBetween('tanggal_semai', [$dari, $sampai])->orderBy('tanggal_semai')->get()
                    ->map(fn ($b) => [$b->kode, $b->varietas, $b->tanggal_semai->format('d-m-Y'), $b->jumlah_bibit,
                        $b->bibit_lolos_seleksi ?? '-', $b->tanggal_tanam?->format('d-m-Y') ?? '-', ucfirst($b->tahap)])->all(),
            ],
            'panen' => [
                ['Tanggal', 'Budidaya', 'Jumlah Buah', 'Berat (kg)', 'Kualitas', 'Brix', 'Keterangan'],
                Panen::with('budidaya')->whereBetween('tanggal_panen', [$dari, $sampai])->orderBy('tanggal_panen')->get()
                    ->map(fn ($p) => [$p->tanggal_panen->format('d-m-Y'), $p->budidaya?->label(), $p->jumlah_buah,
                        $p->berat_total_kg, $p->kualitas, $p->brix ?? '-', $p->keterangan ?? '-'])->all(),
            ],
            default => [
                ['Waktu', 'Budidaya', 'pH', 'PPM/TDS', 'Status', 'Catatan'],
                Monitoring::with('budidaya')->whereBetween('waktu_ukur', [$dari, $sampai])->orderBy('waktu_ukur')->get()
                    ->map(fn ($m) => [$m->waktu_ukur->format('d-m-Y H:i'), $m->budidaya?->label() ?? '-', $m->ph, $m->ppm,
                        ucfirst($m->status), $m->catatan ?? '-'])->all(),
            ],
        };
    }
}
