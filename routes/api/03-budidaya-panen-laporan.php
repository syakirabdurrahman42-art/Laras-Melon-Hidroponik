<?php

use App\Http\Controllers\Api\BudidayaController;
use App\Http\Controllers\Api\LaporanController;
use App\Http\Controllers\Api\PanenController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:pengelola,admin'])->group(function () {
    Route::apiResource('budidaya', BudidayaController::class)->parameters(['budidaya' => 'budidaya']);
    Route::apiResource('panen', PanenController::class)->parameters(['panen' => 'panen']);
    Route::get('/laporan', LaporanController::class);
});
