<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\JadwalResource;
use App\Http\Resources\MonitoringResource;
use App\Models\Budidaya;
use App\Models\Jadwal;
use App\Models\Monitoring;
use App\Models\Notifikasi;
use App\Models\Panen;
use App\Models\Pesan;
use App\Services\NotifikasiService;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    public function __invoke(NotifikasiService $notifikasi): JsonResponse
    {
        $notifikasi->cekJadwal();
        $terakhir = Monitoring::with('budidaya')->latest('waktu_ukur')->first();

        return response()->json(['data' => [
            'monitoring_terakhir' => $terakhir ? new MonitoringResource($terakhir) : null,
            'budidaya_aktif' => Budidaya::where('tahap', '!=', 'selesai')->count(),
            'panen_bulan_ini_kg' => (float) Panen::whereMonth('tanggal_panen', now()->month)->whereYear('tanggal_panen', now()->year)->sum('berat_total_kg'),
            'jadwal_terdekat' => JadwalResource::collection(Jadwal::where('selesai', false)->where('tanggal', '>=', today())->orderBy('tanggal')->take(3)->get()),
            'notifikasi_belum_dibaca' => Notifikasi::belumDibaca()->count(),
            'pesan_baru' => Pesan::where('status', 'belum_dibaca')->count(),
        ]]);
    }
}
