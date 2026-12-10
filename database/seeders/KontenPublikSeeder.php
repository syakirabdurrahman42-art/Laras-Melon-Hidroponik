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
                'isi' => 'Menjadi kebun melon hidroponik yang unggul sebagai pusat budidaya, edukasi, penelitian, dan pemberdayaan masyarakat di bidang pertanian.'],
            ['kunci' => 'misi', 'judul' => 'Misi',
                'isi' => implode("\n", [
                    'Mengembangkan budidaya melon hidroponik secara inovatif, efektif, dan berkelanjutan.',
                    'Menyediakan sarana edukasi dan pelatihan mengenai budidaya melon hidroponik, mulai dari penyemaian hingga proses panen.',
                    'Mendukung kegiatan penelitian mahasiswa dengan menyediakan fasilitas dan pendampingan bagi mahasiswa yang melakukan penelitian di bidang hidroponik.',
                    'Berbagi pengetahuan dan pengalaman kepada masyarakat, sekolah, instansi, maupun kelompok yang ingin mempelajari budidaya melon hidroponik.',
                    'Memberdayakan masyarakat melalui pengembangan keterampilan dan peluang usaha di bidang budidaya melon hidroponik.',
                    'Mendorong inovasi dalam pertanian hidroponik agar dapat menjadi peluang usaha yang bermanfaat dan berkelanjutan.',
                ])],
            ['kunci' => 'kontak', 'judul' => 'Alamat',
                'isi' => 'Desa Pasir Kulon, Kecamatan Karanglewas, Kabupaten Banyumas, Jawa Tengah'],
        ];

        foreach ($data as $row) {
            KontenPublik::updateOrCreate(['kunci' => $row['kunci']], $row);
        }
    }
}
