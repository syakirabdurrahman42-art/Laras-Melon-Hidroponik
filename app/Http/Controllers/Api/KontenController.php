<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\KontenRequest;
use App\Models\KontenPublik;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class KontenController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(['data' => KontenPublik::orderBy('id')->get()]);
    }

    public function update(KontenRequest $request, KontenPublik $konten): JsonResponse
    {
        $data = $request->validated();
        if ($request->hasFile('gambar')) {
            if ($konten->gambar) {
                Storage::disk('public')->delete($konten->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('konten', 'public');
        }
        $konten->update($data);

        return response()->json(['message' => 'Konten publik diperbarui.', 'data' => $konten]);
    }
}
