<?php

/* ANGGOTA 4 — API Publik (tanpa token), Jadwal, Notifikasi, Pesan */

use App\Http\Controllers\Api\JadwalController;
use App\Http\Controllers\Api\NotifikasiController;
use App\Http\Controllers\Api\PesanController;
use App\Http\Controllers\Api\PublikController;
use Illuminate\Support\Facades\Route;

Route::prefix('publik')->group(function () {
    Route::get('/konten', [PublikController::class, 'konten']);
    Route::get('/tentang-kami', [PublikController::class, 'tentangKami']);
    Route::post('/pesan', [PublikController::class, 'kirimPesan'])->middleware('throttle:5,1');
});

Route::middleware(['auth:sanctum', 'role:pengelola,admin'])->group(function () {
    Route::apiResource('jadwal', JadwalController::class)->parameters(['jadwal' => 'jadwal']);
    Route::patch('/jadwal/{jadwal}/selesai', [JadwalController::class, 'toggle']);

    Route::get('/notifikasi', [NotifikasiController::class, 'index']);
    Route::patch('/notifikasi/{notifikasi}/baca', [NotifikasiController::class, 'baca']);

    Route::get('/pesan', [PesanController::class, 'index']);
    Route::get('/pesan/{pesan}', [PesanController::class, 'show']);
    Route::patch('/pesan/{pesan}/selesai', [PesanController::class, 'selesai']);
    Route::delete('/pesan/{pesan}', [PesanController::class, 'destroy']);
});
