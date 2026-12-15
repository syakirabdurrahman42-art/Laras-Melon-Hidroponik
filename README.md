# Tubes Website Lara's Melon Hidroponik (Laravel)

Sistem informasi monitoring dan pengelolaan budidaya melon hidroponik, mengikuti laporan Tugas Besar APSI Kelompok F
dan pola Modul Praktikum Laravel (Laravel 13, PHP ≥ 8.3, MySQL, Blade, Git milestone).

Hak akses:
- **Masyarakat** (tanpa login): Dashboard Publik, Tentang Kami (profil, visi, misi), Hubungi Pemilik.
- **Pengelola/Pemilik & Admin**: Dashboard Pengelola, Data Budidaya, Monitoring pH & PPM/TDS, Data Panen,
  Kalender Penjadwalan, Notifikasi Peringatan, Laporan & Riwayat, Pesan Masuk.
- **Admin saja**: Kelola Akun (termasuk mendaftarkan akun Pengelola/Pemilik), Settings, Konten Halaman Publik.
- Tidak ada halaman registrasi. Akun Pengelola dibuatkan oleh Admin.

## Cara memasang (setelah clone repositori)

```bash
git clone https://github.com/<akun-ketua>/Tubes-Website-Laras-Melon-Hidroponik.git
cd Tubes-Website-Laras-Melon-Hidroponik
composer install
copy .env.example .env
php artisan key:generate
mysql -u root -e "CREATE DATABASE laras_melon CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
```

(Database juga bisa dibuat lewat phpMyAdmin XAMPP: http://localhost/phpmyadmin → New → `laras_melon`.)

Ubah `.env` (lihat juga `env-tambahan.txt`):

```
APP_NAME="Lara's Melon Hidroponik"
APP_LOCALE=id
APP_TIMEZONE=Asia/Jakarta
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laras_melon
DB_USERNAME=root
DB_PASSWORD=
```

Buka juga `config/app.php`. Jika baris `'timezone'` masih bernilai `'UTC'`, ubah menjadi `'Asia/Jakarta'`.

Lalu jalankan:

```bash
php artisan config:clear
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka http://127.0.0.1:8000 (di HP: gunakan mode tampilan HP di DevTools, atau akses IP laptop dari HP satu Wi-Fi
dengan `php artisan serve --host=0.0.0.0`).

## Akun uji (hanya untuk lokal)

| Peran | Username | Kata sandi |
|---|---|---|
| Admin | admin | Admin12345! |
| Pengelola/Pemilik | pengelola | Pengelola123! |

`DataContohSeeder` mengisi contoh budidaya, monitoring, panen, dan jadwal. Hapus dari `DatabaseSeeder` bila tidak diperlukan.

## REST API

Semua fitur juga tersedia sebagai REST API JSON di `/api` (lihat `routes/api.php`).

1. `POST /api/login` dengan `{"username":"admin","password":"Admin12345!"}` → dapat `token`.
2. Kirim header `Accept: application/json` dan `Authorization: Bearer {token}` di setiap request berikutnya.
3. Endpoint publik (`/api/publik/...`) tidak butuh token.

Koleksi Postman siap impor: `docs/Laras-Melon-API.postman_collection.json` (token otomatis tersimpan setelah request Login).
Cek daftar route: `php artisan route:list --path=api`.

## Pembagian tugas (Kelompok F)

| Anggota | Fitur | Route |
|---|---|---|
| Fondasi bersama (di-push Anggota 1) | Database (migrasi, model, seeder), layout, CSS/JS, middleware role, NotifikasiService | `routes/web.php`, `routes/api.php` (pemuat) |
| 1 | Manajemen User: login, kelola akun (admin), settings, konten publik | `routes/web/01-…`, `routes/api/01-…` |
| 2 | Monitoring nutrisi (pH, PPM, suhu) + Dashboard | `routes/web/02-…`, `routes/api/02-…` |
| 3 | Budidaya/Bibit + Panen + Laporan & Pendapatan | `routes/web/03-…`, `routes/api/03-…` |
| 4 | Halaman Masyarakat + Pesan Masuk + Kalender/Jadwal + Notifikasi | `routes/web/04-…`, `routes/api/04-…` |
