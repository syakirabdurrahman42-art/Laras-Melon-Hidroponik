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
<<<<<<< HEAD
            'email' => 'admin@gmail.com',
=======
            'email' => 'admin@larasmelon.test',
>>>>>>> 44d11ee1be795c997604d5b6d74da6a7ddda15d6
            'password' => Hash::make('Admin12345!'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        User::updateOrCreate(['username' => 'pengelola'], [
            'name' => 'Bapak Sugeng Prayitno',
<<<<<<< HEAD
            'email' => 'sugengprayitno123@gmail.com',
=======
            'email' => 'pengelola@larasmelon.test',
>>>>>>> 44d11ee1be795c997604d5b6d74da6a7ddda15d6
            'password' => Hash::make('Pengelola123!'),
            'role' => 'pengelola',
            'is_active' => true,
        ]);
    }
}
