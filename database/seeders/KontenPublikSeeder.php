<?php

namespace Database\Seeders;

use App\Models\KontenPublik;
use Illuminate\Database\Seeder;

class KontenPublikSeeder extends Seeder
{
    public function run(): void
    {
        $data = [
            ['kunci' => 'beranda', 'judul' => "Lara's Melon Hidroponik",
                'isi' => 'Budidaya melon hidroponik di greenhouse Desa Pasir Kulon, Karanglewas, Banyumas. Melon berkualitas dengan tingkat kemanisan sekitar 16–19° Brix.'],
            ['kunci' => 'tentang_kami', 'judul' => 'Tentang Kami',
                'isi' => "Lara's Melon Hidroponik adalah usaha budidaya melon yang didirikan dan dikelola langsung oleh Bapak Sugeng Prayitno. Budidaya dilakukan di dalam greenhouse dengan instalasi hidroponik sehingga penggunaan lahan lebih efisien.\n\nVarietas yang dibudidayakan antara lain melon berjaring (netted melon) dan melon kuning tanpa jaring, salah satunya Golden Aroma. Tahapan budidaya meliputi persiapan instalasi, penyemaian benih, pemindahan bibit, pemberian nutrisi, pemeliharaan, pengamatan pembungaan, panen, dan penanganan hasil panen."],
            ['kunci' => 'visi', 'judul' => 'Visi',
                'isi' => '(Isi visi sesuai konfirmasi dengan pemilik.)'],
            ['kunci' => 'misi', 'judul' => 'Misi',
                'isi' => "(Isi misi sesuai konfirmasi dengan pemilik, satu misi per baris.)"],
            ['kunci' => 'kontak', 'judul' => 'Alamat',
                'isi' => 'Desa Pasir Kulon, Kecamatan Karanglewas, Kabupaten Banyumas, Jawa Tengah'],
        ];

        foreach ($data as $row) {
            KontenPublik::updateOrCreate(['kunci' => $row['kunci']], $row);
        }
    }
}
