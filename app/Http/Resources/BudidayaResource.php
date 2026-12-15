<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BudidayaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'kode' => $this->kode,
            'varietas' => $this->varietas,
            'tanggal_semai' => $this->tanggal_semai?->toDateString(),
            'jumlah_bibit' => $this->jumlah_bibit,
            'bibit_lolos_seleksi' => $this->bibit_lolos_seleksi,
            'tanggal_tanam' => $this->tanggal_tanam?->toDateString(),
            'tahap' => $this->tahap,
            'perkembangan' => $this->perkembangan,
            'jumlah_monitoring' => $this->whenCounted('monitoring'),
            'jumlah_panen' => $this->whenCounted('panen'),
            'monitoring' => MonitoringResource::collection($this->whenLoaded('monitoring')),
            'panen' => PanenResource::collection($this->whenLoaded('panen')),
            'dibuat_pada' => $this->created_at?->toIso8601String(),
        ];
    }
}
