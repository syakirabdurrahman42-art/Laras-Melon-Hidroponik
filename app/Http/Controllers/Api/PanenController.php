<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PanenRequest;
use App\Http\Resources\PanenResource;
use App\Models\Panen;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PanenController extends Controller
{
    public function index(Request $request)
    {
        return PanenResource::collection(
            Panen::with('budidaya')
                ->when($request->filled('budidaya_id'), fn ($q) => $q->where('budidaya_id', $request->integer('budidaya_id')))
                ->when($request->filled('kualitas'), fn ($q) => $q->where('kualitas', $request->kualitas))
                ->latest('tanggal_panen')->paginate(20)
        );
    }

    public function store(PanenRequest $request): JsonResponse
    {
        $item = Panen::create($request->validated() + ['user_id' => $request->user()->id]);

        return (new PanenResource($item->load('budidaya')))->additional(['message' => 'Data panen disimpan.'])->response()->setStatusCode(201);
    }

    public function show(Panen $panen): PanenResource
    {
        return new PanenResource($panen->load('budidaya'));
    }

    public function update(PanenRequest $request, Panen $panen): PanenResource
    {
        $panen->update($request->validated());

        return (new PanenResource($panen->load('budidaya')))->additional(['message' => 'Data panen diperbarui.']);
    }

    public function destroy(Panen $panen): JsonResponse
    {
        $panen->delete();

        return response()->json(['message' => 'Data panen dihapus.']);
    }
}
