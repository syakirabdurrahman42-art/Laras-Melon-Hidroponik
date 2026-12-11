<?php

namespace App\Services;

use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Notifikasi;
use App\Models\Pengaturan;

/**
 * Membuat notifikasi peringatan sesuai activity diagram "Melihat Notifikasi Peringatan":
 * 1) nilai monitoring di luar batas acuan, 2) jadwal kegiatan yang mendekat.
 */
class NotifikasiService
{
    /** Dipanggil setelah data monitoring disimpan. Mengembalikan true jika nilai di luar batas acuan. */
    public function cekMonitoring(Monitoring $monitoring): bool
    {
        $phMin = (float) Pengaturan::nilai('ph_min', 5.5);
        $phMax = (float) Pengaturan::nilai('ph_max', 6.5);
        $ppmMin = (int) Pengaturan::nilai('ppm_min', 800);
        $ppmMax = (int) Pengaturan::nilai('ppm_max', 1800);

        $masalah = [];
        if ($monitoring->ph < $phMin || $monitoring->ph > $phMax) {
            $masalah[] = "pH {$monitoring->ph} (acuan {$phMin}–{$phMax})";
        }
        if ($monitoring->ppm < $ppmMin || $monitoring->ppm > $ppmMax) {
            $masalah[] = "PPM {$monitoring->ppm} (acuan {$ppmMin}–{$ppmMax})";
        }

        $monitoring->update(['status' => $masalah ? 'peringatan' : 'normal']);

        if ($masalah) {
            Notifikasi::updateOrCreate(
                ['sumber_key' => 'monitoring-'.$monitoring->id],
                [
                    'jenis' => 'monitoring',
                    'judul' => 'Nilai monitoring di luar batas acuan',
                    'pesan' => 'Pengukuran '.$monitoring->waktu_ukur->format('d-m-Y H:i').': '.implode(', ', $masalah).'. Segera periksa larutan nutrisi.',
                    'dibaca_at' => null,
                ]
            );
        } else {
            Notifikasi::where('sumber_key', 'monitoring-'.$monitoring->id)->delete();
        }

        return (bool) $masalah;
    }

    /** Membuat pengingat untuk jadwal yang jatuh dalam N hari ke depan (N dari Settings). */
    public function cekJadwal(): void
    {
        $this->cekTerlewat();

        $hari = (int) Pengaturan::nilai('hari_pengingat', 2);

        Jadwal::where('selesai', false)
            ->whereBetween('tanggal', [today(), today()->addDays($hari)])
            ->get()
            ->each(function (Jadwal $jadwal) {
                Notifikasi::firstOrCreate(
                    ['sumber_key' => 'jadwal-'.$jadwal->id],
                    [
                        'jenis' => 'jadwal',
                        'judul' => 'Pengingat: '.$jadwal->jenis_kegiatan,
                        'pesan' => 'Jadwal '.$jadwal->jenis_kegiatan.' pada '.$jadwal->tanggal->translatedFormat('l, d F Y')
                            .($jadwal->jam ? ' pukul '.substr($jadwal->jam, 0, 5) : '').'. '.($jadwal->keterangan ?? ''),
                    ]
                );
            });
    }

    /** Peringatan untuk jadwal yang tanggalnya sudah lewat tetapi belum ditandai selesai. */
    private function cekTerlewat(): void
    {
        Jadwal::where('selesai', false)
            ->whereDate('tanggal', '<', today())
            ->get()
            ->each(function (Jadwal $jadwal) {
                // pengingat lama diganti peringatan terlewat
                Notifikasi::where('sumber_key', 'jadwal-'.$jadwal->id)->delete();

                Notifikasi::firstOrCreate(
                    ['sumber_key' => 'terlewat-'.$jadwal->id],
                    [
                        'jenis' => 'jadwal',
                        'judul' => 'Jadwal terlewat: '.$jadwal->jenis_kegiatan,
                        'pesan' => 'Jadwal '.$jadwal->jenis_kegiatan.' tanggal '.$jadwal->tanggal->format('d-m-Y').' belum ditandai selesai.',
                    ]
                );
            });
    }
}
