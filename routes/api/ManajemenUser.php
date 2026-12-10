<?php

use App\Http\Controllers\Api\AkunController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\KontenController;
use App\Http\Controllers\Api\PengaturanController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware(['auth:sanctum', 'role:pengelola,admin'])->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth:sanctum', 'role:admin'])->group(function () {
    Route::apiResource('akun', AkunController::class)->parameters(['akun' => 'akun']);
    Route::get('/pengaturan', [PengaturanController::class, 'show']);
    Route::put('/pengaturan', [PengaturanController::class, 'update']);
    Route::get('/konten', [KontenController::class, 'index']);
    Route::put('/konten/{konten:kunci}', [KontenController::class, 'update']);
});