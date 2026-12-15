<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PesanResource;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PesanController extends Controller
{
    public function index(Request $request)
    {
        return PesanResource::collection(
            Pesan::when($request->filled('status'), fn ($q) => $q->where('status', $request->status))->latest()->paginate(20)
        );
    }

    public function show(Pesan $pesan): PesanResource
    {
        if ($pesan->status === 'belum_dibaca') {
            $pesan->update(['status' => 'dibaca', 'dibaca_at' => now()]);
        }

        return new PesanResource($pesan);
    }

    public function selesai(Pesan $pesan): PesanResource
    {
        $pesan->update(['status' => 'selesai']);

        return (new PesanResource($pesan))->additional(['message' => 'Pesan ditandai selesai ditindaklanjuti.']);
    }

    public function destroy(Pesan $pesan): JsonResponse
    {
        $pesan->delete();

        return response()->json(['message' => 'Pesan dihapus.']);
    }
}
