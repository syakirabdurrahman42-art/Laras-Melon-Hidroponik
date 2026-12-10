<?php

namespace App\Http\Requests;

use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AkunRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        $akun = $this->route('akun');

        return [
            'name' => ['required', 'max:120'],
            'username' => ['required', 'alpha_dash', 'max:50', Rule::unique('users', 'username')->ignore($akun)],
            'email' => ['required', 'email', 'max:150', Rule::unique('users', 'email')->ignore($akun)],
            'phone' => ['nullable', 'max:30'],
            'role' => ['required', Rule::in(array_keys(User::ROLES))],
            'password' => [$akun ? 'nullable' : 'required', 'confirmed', Password::min(8)],
        ];
    }

    public function attributes(): array
    {
        return ['name' => 'nama', 'phone' => 'nomor HP', 'role' => 'peran', 'password' => 'kata sandi'];
    }
}
