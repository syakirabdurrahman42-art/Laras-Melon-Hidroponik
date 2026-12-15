<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\MonitoringRequest;
use App\Http\Resources\MonitoringResource;
use App\Models\Monitoring;
use App\Services\NotifikasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    public function __construct(private NotifikasiService $notifikasi)
    {
    }

    public function index(Request $request)
    {
        return MonitoringResource::collection(
            Monitoring::with('budidaya')
                ->when($request->filled('budidaya_id'), fn ($q) => $q->where('budidaya_id', $request->integer('budidaya_id')))
                ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
                ->latest('waktu_ukur')->paginate(20)
        );
    }

    public function store(MonitoringRequest $request): JsonResponse
    {
        $item = Monitoring::create($request->validated() + ['user_id' => $request->user()->id]);
        $peringatan = $this->notifikasi->cekMonitoring($item);

        return (new MonitoringResource($item->fresh('budidaya')))
            ->additional(['message' => $peringatan ? 'Tersimpan. Nilai di luar batas acuan, notifikasi dibuat.' : 'Data monitoring disimpan.', 'peringatan' => $peringatan])
            ->response()->setStatusCode(201);
    }

    public function show(Monitoring $monitoring): MonitoringResource
    {
        return new MonitoringResource($monitoring->load('budidaya'));
    }

    public function update(MonitoringRequest $request, Monitoring $monitoring): MonitoringResource
    {
        $monitoring->update($request->validated());
        $this->notifikasi->cekMonitoring($monitoring->fresh());

        return (new MonitoringResource($monitoring->fresh('budidaya')))->additional(['message' => 'Data monitoring diperbarui.']);
    }

    public function destroy(Monitoring $monitoring): JsonResponse
    {
        $monitoring->delete();

        return response()->json(['message' => 'Data monitoring dihapus.']);
    }
}
