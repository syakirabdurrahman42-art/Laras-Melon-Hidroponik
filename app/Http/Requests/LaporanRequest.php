<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LaporanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pengelola', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'kategori' => ['nullable', 'in:monitoring,budidaya,panen'],
            'dari' => ['nullable', 'date'],
            'sampai' => ['nullable', 'date', 'after_or_equal:dari'],
            'unduh' => ['nullable', 'in:excel,pdf'],
        ];
    }
}
