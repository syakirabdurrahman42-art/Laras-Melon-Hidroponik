<?php

/* ANGGOTA 4 — Halaman Masyarakat (Beranda, Tentang Kami, Hubungi Pemilik), Pesan Masuk (respons admin),
   Kalender Penjadwalan, Notifikasi */

use App\Http\Controllers\HubungiPemilikController;
use App\Http\Controllers\Panel\JadwalController;
use App\Http\Controllers\Panel\NotifikasiController;
use App\Http\Controllers\Panel\PesanController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

// Masyarakat (tanpa login)
Route::get('/', [PublikController::class, 'index'])->name('publik.index');
Route::get('/tentang-kami', [PublikController::class, 'tentangKami'])->name('publik.tentang');
Route::get('/hubungi-pemilik', [HubungiPemilikController::class, 'create'])->name('publik.hubungi');
Route::post('/hubungi-pemilik', [HubungiPemilikController::class, 'store'])->middleware('throttle:5,1')->name('publik.hubungi.store');

// Panel Pengelola & Admin
Route::prefix('panel')->name('panel.')->middleware(['auth', 'role:pengelola,admin'])->group(function () {
    Route::get('/jadwal', [JadwalController::class, 'index'])->name('jadwal.index');
    Route::post('/jadwal', [JadwalController::class, 'store'])->name('jadwal.store');
    Route::get('/jadwal/{jadwal}/edit', [JadwalController::class, 'edit'])->name('jadwal.edit');
    Route::put('/jadwal/{jadwal}', [JadwalController::class, 'update'])->name('jadwal.update');
    Route::patch('/jadwal/{jadwal}/selesai', [JadwalController::class, 'toggle'])->name('jadwal.toggle');
    Route::delete('/jadwal/{jadwal}', [JadwalController::class, 'destroy'])->name('jadwal.destroy');

    Route::get('/notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
    Route::patch('/notifikasi/baca-semua', [NotifikasiController::class, 'bacaSemua'])->name('notifikasi.bacaSemua');
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca'])->name('notifikasi.baca');

    Route::get('/pesan', [PesanController::class, 'index'])->name('pesan.index');
    Route::get('/pesan/{pesan}', [PesanController::class, 'show'])->name('pesan.show');
    Route::patch('/pesan/{pesan}/selesai', [PesanController::class, 'selesai'])->name('pesan.selesai');
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy'])->name('pesan.destroy');
});
