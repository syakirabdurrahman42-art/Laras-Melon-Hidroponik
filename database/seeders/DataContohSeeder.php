<?php

namespace Database\Seeders;

use App\Models\Budidaya;
use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Panen;
use App\Models\User;
use App\Services\NotifikasiService;
use Illuminate\Database\Seeder;

/** Data uji agar dashboard dan laporan langsung terisi. Boleh dihapus sebelum dipakai sungguhan. */
class DataContohSeeder extends Seeder
{
    public function run(): void
    {
        $pengelola = User::where('username', 'pengelola')->first();

        $budidaya = Budidaya::updateOrCreate(['kode' => 'BDY-2026-01'], [
            'user_id' => $pengelola?->id,
            'varietas' => 'Golden Aroma',
            'tanggal_semai' => now()->subDays(80),
            'jumlah_bibit' => 250,
            'bibit_lolos_seleksi' => 230,
            'tanggal_tanam' => now()->subDays(68),
            'tahap' => 'panen',
            'perkembangan' => 'Buah sudah berjaring rata, siap panen bertahap.',
        ]);

        Budidaya::updateOrCreate(['kode' => 'BDY-2026-02'], [
            'user_id' => $pengelola?->id,
            'varietas' => 'Melon Netted',
            'tanggal_semai' => now()->subDays(20),
            'jumlah_bibit' => 200,
            'bibit_lolos_seleksi' => 186,
            'tanggal_tanam' => now()->subDays(8),
            'tahap' => 'vegetatif',
            'perkembangan' => 'Pertumbuhan daun baik, beberapa bibit tumbuh lebih lambat.',
        ]);

        if (Monitoring::count() === 0) {
            $service = new NotifikasiService();
            foreach ([[6.0, 1200], [6.2, 1350], [6.9, 1900]] as $i => [$ph, $ppm]) {
                $m = Monitoring::create([
                    'budidaya_id' => $budidaya->id,
                    'user_id' => $pengelola?->id,
                    'waktu_ukur' => now()->subDays(2 - $i)->setTime(7, 0),
                    'ph' => $ph,
                    'ppm' => $ppm,
                    'catatan' => 'Pengukuran pagi',
                ]);
                $service->cekMonitoring($m);
            }
        }

        Panen::firstOrCreate(['budidaya_id' => $budidaya->id, 'tanggal_panen' => now()->subDay()->toDateString()], [
            'user_id' => $pengelola?->id,
            'jumlah_buah' => 120,
            'berat_total_kg' => 168.5,
            'kualitas' => 'A',
            'brix' => 17.5,
            'keterangan' => 'Panen tahap pertama',
        ]);

        Jadwal::firstOrCreate(['tanggal' => now()->addDay()->toDateString(), 'jenis_kegiatan' => 'Pemeriksaan Nutrisi'], [
            'user_id' => $pengelola?->id,
            'jam' => '07:00',
            'keterangan' => 'Cek pH dan PPM semua bak nutrisi',
        ]);
    }
}
