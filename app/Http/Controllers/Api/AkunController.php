<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\AkunRequest;
use App\Http\Resources\AkunResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/** API Admin: Mengelola Akun Pengguna + Mendaftar Akun Pengelola/Pemilik (POST). */
class AkunController extends Controller
{
    public function index()
    {
        return AkunResource::collection(User::orderBy('role')->orderBy('name')->paginate(20));
    }

    public function store(AkunRequest $request): JsonResponse
    {
        $akun = User::create($request->validated() + ['is_active' => true]);

        return (new AkunResource($akun))->additional(['message' => 'Akun berhasil didaftarkan.'])->response()->setStatusCode(201);
    }

    public function show(User $akun): AkunResource
    {
        return new AkunResource($akun);
    }

    public function update(AkunRequest $request, User $akun): JsonResponse
    {
        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']);
        }
        if ($request->has('is_active')) {
            $data['is_active'] = $request->boolean('is_active');
        }
        if ($akun->is($request->user()) && (($data['role'] ?? 'admin') !== 'admin' || ($data['is_active'] ?? true) === false)) {
            return response()->json(['message' => 'Tidak dapat menurunkan peran atau menonaktifkan akun sendiri.'], 422);
        }
        $akun->update($data);

        return (new AkunResource($akun))->additional(['message' => 'Akun diperbarui.'])->response();
    }

    public function destroy(Request $request, User $akun): JsonResponse
    {
        if ($akun->is($request->user())) {
            return response()->json(['message' => 'Akun yang sedang dipakai tidak dapat dihapus.'], 422);
        }
        $akun->tokens()->delete();
        $akun->delete();

        return response()->json(['message' => 'Akun dihapus.']);
    }
}
