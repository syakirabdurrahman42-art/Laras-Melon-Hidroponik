<?php

namespace App\Http\Requests;

use App\Models\Pesan;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class KirimPesanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // Masyarakat tidak perlu login
    }

    public function rules(): array
    {
        return [
            'nama' => ['required', 'max:120'],
            'instansi' => ['nullable', 'max:150'],
            'kontak' => ['required', 'max:120', 'regex:/^([^@\s]+@[^@\s]+\.[^@\s]+|[0-9+\-\s]{8,20})$/'],
            'keperluan' => ['required', Rule::in(Pesan::KEPERLUAN)],
            'isi' => ['required', 'string', 'min:10', 'max:2000'],
        ];
    }

    public function messages(): array
    {
        return ['kontak.regex' => 'Kontak harus berupa email atau nomor WhatsApp yang valid.'];
    }

    public function attributes(): array
    {
        return ['isi' => 'isi pesan'];
    }
}
