<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PanenResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'budidaya_id' => $this->budidaya_id,
            'budidaya' => $this->whenLoaded('budidaya', fn () => $this->budidaya?->label()),
            'tanggal_panen' => $this->tanggal_panen?->toDateString(),
            'jumlah_buah' => $this->jumlah_buah,
            'berat_total_kg' => (float) $this->berat_total_kg,
            'kualitas' => $this->kualitas,
            'brix' => $this->brix !== null ? (float) $this->brix : null,
            'keterangan' => $this->keterangan,
        ];
    }
}
