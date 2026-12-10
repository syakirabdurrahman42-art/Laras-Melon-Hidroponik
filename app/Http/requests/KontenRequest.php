<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\File;

class KontenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'judul' => ['required', 'max:150'],
            'isi' => ['required', 'string', 'max:5000'],
            'gambar' => ['nullable', File::image()->max('2mb')],
        ];
    }
}
