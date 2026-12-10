<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Budidaya;
use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Notifikasi;
use App\Models\Panen;
use App\Models\Pesan;
use App\Services\NotifikasiService;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(NotifikasiService $notifikasi): View
    {
        $notifikasi->cekJadwal();

        return view('panel.dashboard', [
            'monitoringTerakhir' => Monitoring::with('budidaya')->latest('waktu_ukur')->first(),
            'budidayaAktif' => Budidaya::whereNotIn('tahap', ['selesai'])->count(),
            'panenBulanIni' => Panen::whereMonth('tanggal_panen', now()->month)->whereYear('tanggal_panen', now()->year)->sum('berat_total_kg'),
            'jadwalTerdekat' => Jadwal::where('selesai', false)->where('tanggal', '>=', today())->orderBy('tanggal')->orderBy('jam')->take(3)->get(),
            'notifikasiBaru' => Notifikasi::belumDibaca()->latest()->take(3)->get(),
            'pesanBaru' => Pesan::where('status', 'belum_dibaca')->count(),
        ]);
    }
}
