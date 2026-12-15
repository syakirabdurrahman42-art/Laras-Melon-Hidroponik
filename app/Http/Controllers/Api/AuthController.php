<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use App\Http\Resources\AkunResource;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function login(LoginRequest $request): JsonResponse
    {
        $field = filter_var($request->username, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';
        $user = User::where($field, $request->username)->where('is_active', true)->first();

        if (! $user || ! Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Username/email atau kata sandi tidak sesuai.'], 401);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'token' => $user->createToken('api-laras-melon')->plainTextToken,
            'token_type' => 'Bearer',
            'user' => new AkunResource($user),
        ]);
    }

    public function me(Request $request): AkunResource
    {
        return new AkunResource($request->user());
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()->delete();

        return response()->json(['message' => 'Token dicabut.']);
    }
}
