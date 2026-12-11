<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PesanResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'nama' => $this->nama,
            'instansi' => $this->instansi,
            'kontak' => $this->kontak,
            'keperluan' => $this->keperluan,
            'isi' => $this->isi,
            'status' => $this->status,
            'dikirim_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
