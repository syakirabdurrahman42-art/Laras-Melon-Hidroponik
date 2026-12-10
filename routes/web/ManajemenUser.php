<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\KontenController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\LoginController;
use Illuminate\Support\Facades\Route;


Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLogin'])->name('login');
    Route::post('/login', [LoginController::class, 'login'])->middleware('throttle:10,1')->name('login.store');
});
Route::post('/keluar', [LoginController::class, 'logout'])->middleware('auth')->name('logout');

// Khusus Admin: Kelola Akun (termasuk mendaftarkan akun pengelola), Settings, Konten Publik
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('akun', AkunController::class)->except('show')->parameters(['akun' => 'akun']);

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/konten', [KontenController::class, 'index'])->name('konten.index');
    Route::get('/konten/{konten}/edit', [KontenController::class, 'edit'])->name('konten.edit');
    Route::put('/konten/{konten}', [KontenController::class, 'update'])->name('konten.update');
});
