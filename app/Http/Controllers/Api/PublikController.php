<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KirimPesanRequest;
use App\Http\Resources\PesanResource;
use App\Models\KontenPublik;
use App\Models\Pesan;
use Illuminate\Http\JsonResponse;

/** API Masyarakat (tanpa token): Dashboard Publik, Tentang Kami, Hubungi Pemilik. */
class PublikController extends Controller
{
    public function konten(): JsonResponse
    {
        return response()->json(['data' => KontenPublik::all(['kunci', 'judul', 'isi', 'gambar'])->keyBy('kunci')]);
    }

    public function tentangKami(): JsonResponse
    {
        $k = KontenPublik::whereIn('kunci', ['tentang_kami', 'visi', 'misi'])->get()->keyBy('kunci');

        if ($k->isEmpty()) {
            return response()->json(['message' => 'Informasi belum tersedia.'], 404);
        }

        return response()->json(['data' => [
            'tentang_kami' => $k->get('tentang_kami')?->isi,
            'visi' => $k->get('visi')?->isi,
            'misi' => array_values(array_filter(array_map('trim', preg_split('/\r\n|\n/', $k->get('misi')?->isi ?? '')))),
        ]]);
    }

    public function kirimPesan(KirimPesanRequest $request): JsonResponse
    {
        $pesan = Pesan::create($request->validated() + ['status' => 'belum_dibaca']);

        return (new PesanResource($pesan))
            ->additional(['message' => 'Pesan berhasil dikirim.'])
            ->response()->setStatusCode(201);
    }
}
