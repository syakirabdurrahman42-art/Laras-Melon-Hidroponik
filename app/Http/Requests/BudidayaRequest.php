<?php

namespace App\Http\Requests;

use App\Models\Budidaya;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class BudidayaRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pengelola', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'kode' => ['required', 'max:30', Rule::unique('budidaya', 'kode')->ignore($this->route('budidaya'))],
            'varietas' => ['required', 'max:100'],
            'tanggal_semai' => ['required', 'date'],
            'jumlah_bibit' => ['required', 'integer', 'min:1'],
            'bibit_lolos_seleksi' => ['nullable', 'integer', 'min:0', 'lte:jumlah_bibit'],
            'tanggal_tanam' => ['nullable', 'date', 'after_or_equal:tanggal_semai'],
            'tahap' => ['required', Rule::in(Budidaya::TAHAP)],
            'perkembangan' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function attributes(): array
    {
        return ['bibit_lolos_seleksi' => 'bibit lolos seleksi', 'tanggal_semai' => 'tanggal semai', 'tanggal_tanam' => 'tanggal tanam'];
    }
}
