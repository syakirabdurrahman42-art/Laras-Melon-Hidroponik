<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JadwalResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tanggal' => $this->tanggal?->toDateString(),
            'jam' => $this->jam ? substr($this->jam, 0, 5) : null,
            'jenis_kegiatan' => $this->jenis_kegiatan,
            'keterangan' => $this->keterangan,
            'selesai' => $this->selesai,
        ];
    }
}
