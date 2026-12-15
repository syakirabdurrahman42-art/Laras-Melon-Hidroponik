<?php


use App\Http\Controllers\Panel\DashboardController;
use App\Http\Controllers\Panel\MonitoringController;
use Illuminate\Support\Facades\Route;

Route::prefix('panel')->name('panel.')->middleware(['auth', 'role:pengelola,admin'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('monitoring', MonitoringController::class)->except('show')->parameters(['monitoring' => 'monitoring']);
});
