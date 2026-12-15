<?php

namespace App\Http\Requests;

use App\Models\Panen;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PanenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return in_array($this->user()?->role, ['pengelola', 'admin'], true);
    }

    public function rules(): array
    {
        return [
            'budidaya_id' => ['required', 'exists:budidaya,id'],
            'tanggal_panen' => ['required', 'date', 'before_or_equal:today'],
            'jumlah_buah' => ['required', 'integer', 'min:1'],
            'berat_total_kg' => ['required', 'numeric', 'min:0.1'],
            'kualitas' => ['required', Rule::in(array_keys(Panen::KUALITAS))],
            'brix' => ['nullable', 'numeric', 'between:0,30'],
            'keterangan' => ['nullable', 'string', 'max:1000'],
        ];
    }

    public function attributes(): array
    {
        return ['budidaya_id' => 'budidaya', 'berat_total_kg' => 'berat total'];
    }
}
