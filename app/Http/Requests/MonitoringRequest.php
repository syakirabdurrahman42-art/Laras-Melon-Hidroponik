<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MonitoringRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pengelola', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'budidaya_id' => ['nullable', 'exists:budidaya,id'],
            'waktu_ukur' => ['required', 'date', 'before_or_equal:now'],
            'ph' => ['required', 'numeric', 'between:0,14'],
            'ppm' => ['required', 'integer', 'min:0', 'max:5000'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['waktu_ukur' => 'waktu pengukuran', 'ph' => 'nilai pH', 'ppm' => 'nilai PPM/TDS'];
    }
}
