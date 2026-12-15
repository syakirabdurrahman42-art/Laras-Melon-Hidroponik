<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use Illuminate\Database\Seeder;

class PengaturanSeeder extends Seeder
{
    public function run(): void
    {
        // Nilai awal batas acuan. Sesuaikan dengan acuan dari pengelola.
        $data = [
            ['kunci' => 'ph_min', 'nilai' => '5.5', 'label' => 'Batas minimum pH'],
            ['kunci' => 'ph_max', 'nilai' => '6.5', 'label' => 'Batas maksimum pH'],
            ['kunci' => 'ppm_min', 'nilai' => '800', 'label' => 'Batas minimum PPM/TDS'],
            ['kunci' => 'ppm_max', 'nilai' => '1800', 'label' => 'Batas maksimum PPM/TDS'],
            ['kunci' => 'hari_pengingat', 'nilai' => '2', 'label' => 'Pengingat jadwal (hari sebelum kegiatan)'],
        ];

        foreach ($data as $row) {
            Pengaturan::updateOrCreate(['kunci' => $row['kunci']], $row);
        }
    }
}
