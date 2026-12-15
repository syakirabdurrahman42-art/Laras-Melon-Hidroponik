<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanRequest;
use App\Services\LaporanService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Carbon;

class LaporanController extends Controller
{
    /** GET /api/laporan?kategori=monitoring&dari=2026-12-01&sampai=2026-12-31 */
    public function __invoke(LaporanRequest $request, LaporanService $laporan): JsonResponse
    {
        $kategori = $request->input('kategori', 'monitoring');
        $dari = Carbon::parse($request->input('dari', now()->startOfMonth()))->startOfDay();
        $sampai = Carbon::parse($request->input('sampai', now()))->endOfDay();
        [$kolom, $baris] = $laporan->ambil($kategori, $dari, $sampai);

        return response()->json([
            'kategori' => $kategori,
            'dari' => $dari->toDateString(),
            'sampai' => $sampai->toDateString(),
            'jumlah' => count($baris),
            'kolom' => $kolom,
            'data' => $baris,
        ]);
    }
}
