<?php


use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\MonitoringController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum', 'role:pengelola,admin'])->group(function () {
    Route::get('/dashboard', DashboardController::class);
    Route::apiResource('monitoring', MonitoringController::class)->parameters(['monitoring' => 'monitoring']);
});
