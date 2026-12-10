<?php

namespace App\Http\Requests;

use App\Models\Jadwal;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class JadwalRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pengelola', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'tanggal' => ['required', 'date'],
            'jam' => ['nullable', 'date_format:H:i'],
            'jenis_kegiatan' => ['required', Rule::in(Jadwal::JENIS)],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
