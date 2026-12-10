<?php

/* ANGGOTA 4 — Halaman Masyarakat (Beranda, Tentang Kami, Hubungi Pemilik), Pesan Masuk (respons admin),
   Kalender Penjadwalan, Notifikasi */

use App\Http\Controllers\HubungiPemilikController;
use App\Http\Controllers\PublikController;
use Illuminate\Support\Facades\Route;

// Masyarakat (tanpa login)
Route::get('/', [PublikController::class, 'index'])->name('publik.index');
Route::get('/tentang-kami', [PublikController::class, 'tentangKami'])->name('publik.tentang');
Route::get('/hubungi-pemilik', [HubungiPemilikController::class, 'create'])->name('publik.hubungi');
Route::post('/hubungi-pemilik', [HubungiPemilikController::class, 'store'])->middleware('throttle:5,1')->name('publik.hubungi.store');
