<?php

namespace App\Providers;

use App\Models\Notifikasi;
use App\Models\Pesan;
use Carbon\Carbon;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Paginator::defaultView('pagination.default');
        Carbon::setLocale('id');

        // Jumlah notifikasi & pesan baru untuk badge di menu panel.
        View::composer('layouts.panel', function ($view) {
            if (Schema::hasTable('notifikasi')) {
                $view->with('jumlahNotifikasi', Notifikasi::belumDibaca()->count());
                $view->with('jumlahPesan', Pesan::where('status', 'belum_dibaca')->count());
            }
        });
    }
}
