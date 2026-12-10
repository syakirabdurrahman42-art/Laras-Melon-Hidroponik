<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PengaturanRequest;
use App\Models\Pengaturan;
use Illuminate\Http\JsonResponse;

class PengaturanController extends Controller
{
    public function show(): JsonResponse
    {
        return response()->json(['data' => Pengaturan::pluck('nilai', 'kunci')]);
    }

    public function update(PengaturanRequest $request): JsonResponse
    {
        foreach ($request->validated() as $kunci => $nilai) {
            Pengaturan::where('kunci', $kunci)->update(['nilai' => $nilai]);
        }

        return response()->json(['message' => 'Pengaturan diperbarui.', 'data' => Pengaturan::pluck('nilai', 'kunci')]);
    }
}