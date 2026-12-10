<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Services\NotifikasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class NotifikasiController extends Controller
{
    public function index(Request $request, NotifikasiService $service): JsonResponse
    {
        $service->cekJadwal();
        $data = Notifikasi::when($request->boolean('belum_dibaca'), fn ($q) => $q->belumDibaca())->latest()->paginate(20);

        return response()->json($data);
    }

    public function baca(Notifikasi $notifikasi): JsonResponse
    {
        $notifikasi->update(['dibaca_at' => now()]);

        return response()->json(['message' => 'Notifikasi ditandai dibaca.', 'data' => $notifikasi]);
    }
}
