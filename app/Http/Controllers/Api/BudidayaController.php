<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\BudidayaRequest;
use App\Http\Resources\BudidayaResource;
use App\Models\Budidaya;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BudidayaController extends Controller
{
    public function index(Request $request)
    {
        return BudidayaResource::collection(
            Budidaya::withCount(['monitoring', 'panen'])
                ->when($request->filled('tahap'), fn ($q) => $q->where('tahap', $request->tahap))
                ->latest('tanggal_semai')->paginate(15)
        );
    }

    public function store(BudidayaRequest $request): JsonResponse
    {
        $item = Budidaya::create($request->validated() + ['user_id' => $request->user()->id]);

        return (new BudidayaResource($item))->additional(['message' => 'Data budidaya berhasil disimpan.'])->response()->setStatusCode(201);
    }

    public function show(Budidaya $budidaya): BudidayaResource
    {
        return new BudidayaResource($budidaya->load(['monitoring', 'panen'])->loadCount(['monitoring', 'panen']));
    }

    public function update(BudidayaRequest $request, Budidaya $budidaya): BudidayaResource
    {
        $budidaya->update($request->validated());

        return (new BudidayaResource($budidaya))->additional(['message' => 'Data budidaya diperbarui.']);
    }

    public function destroy(Budidaya $budidaya): JsonResponse
    {
        if ($budidaya->panen()->exists()) {
            return response()->json(['message' => 'Budidaya sudah memiliki data panen sehingga tidak dapat dihapus.'], 422);
        }
        $budidaya->delete();

        return response()->json(['message' => 'Data budidaya dihapus.']);
    }
}
