<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunSeeder extends Seeder
{
    public function run(): void
    {
        // Tidak ada registrasi mandiri: akun awal dibuat lewat seeder,
        // akun berikutnya didaftarkan Admin melalui menu Kelola Akun.
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Administrator',
            'email' => 'admin@larasmelon.test',
            'password' => Hash::make('Admin12345!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['username' => 'pengelola'], [
            'name' => 'Bapak Sugeng Prayitno',
            'email' => 'pengelola@larasmelon.test',
            'password' => Hash::make('Pengelola123!'),
            'role' => 'pengelola',
            'is_active' => true,
        ]);
    }
}
