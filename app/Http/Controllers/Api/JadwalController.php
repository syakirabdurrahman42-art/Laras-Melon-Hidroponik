<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Http\Resources\JadwalResource;
use App\Models\Jadwal;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class JadwalController extends Controller
{
    /** GET /api/jadwal?bulan=2026-12 */
    public function index(Request $request)
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m']]);
        $bulan = $request->filled('bulan') ? Carbon::createFromFormat('Y-m', $request->bulan)->startOfMonth() : now()->startOfMonth();

        return JadwalResource::collection(
            Jadwal::whereBetween('tanggal', [$bulan, $bulan->copy()->endOfMonth()])->orderBy('tanggal')->orderBy('jam')->get()
        );
    }

    public function store(JadwalRequest $request): JsonResponse
    {
        $item = Jadwal::create($request->validated() + ['user_id' => $request->user()->id]);

        return (new JadwalResource($item))->additional(['message' => 'Jadwal disimpan.'])->response()->setStatusCode(201);
    }

    public function show(Jadwal $jadwal): JadwalResource
    {
        return new JadwalResource($jadwal);
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): JadwalResource
    {
        $jadwal->update($request->validated());
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete();

        return (new JadwalResource($jadwal))->additional(['message' => 'Jadwal diperbarui.']);
    }

    public function toggle(Jadwal $jadwal): JadwalResource
    {
        $jadwal->update(['selesai' => ! $jadwal->selesai]);
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete();

        return new JadwalResource($jadwal);
    }

    public function destroy(Jadwal $jadwal): JsonResponse
    {
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete();
        $jadwal->delete();

        return response()->json(['message' => 'Jadwal dihapus.']);
    }
}
