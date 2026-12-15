<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class PengaturanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->role === 'admin';
    }

    public function rules(): array
    {
        return [
            'ph_min' => ['required', 'numeric', 'between:0,14'],
            'ph_max' => ['required', 'numeric', 'between:0,14', 'gt:ph_min'],
            'ppm_min' => ['required', 'integer', 'min:0'],
            'ppm_max' => ['required', 'integer', 'gt:ppm_min'],
            'hari_pengingat' => ['required', 'integer', 'between:0,14'],
        ];
    }

    public function attributes(): array
    {
        return ['ph_min' => 'pH minimum', 'ph_max' => 'pH maksimum', 'ppm_min' => 'PPM minimum', 'ppm_max' => 'PPM maksimum', 'hari_pengingat' => 'hari pengingat'];
    }
}
