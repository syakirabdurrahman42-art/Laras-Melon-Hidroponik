<?php

use App\Http\Controllers\Panel\BudidayaController;
use App\Http\Controllers\Panel\LaporanController;
use App\Http\Controllers\Panel\PanenController;
use Illuminate\Support\Facades\Route;

Route::prefix('panel')->name('panel.')->middleware(['auth', 'role:pengelola,admin'])->group(function () {
    Route::resource('budidaya', BudidayaController::class)->parameters(['budidaya' => 'budidaya']);
    Route::resource('panen', PanenController::class)->except('show')->parameters(['panen' => 'panen']);
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});
