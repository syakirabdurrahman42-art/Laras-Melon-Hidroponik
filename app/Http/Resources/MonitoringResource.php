<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class MonitoringResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'budidaya_id' => $this->budidaya_id,
            'budidaya' => $this->whenLoaded('budidaya', fn () => $this->budidaya?->label()),
            'waktu_ukur' => $this->waktu_ukur?->format('Y-m-d H:i'),
            'ph' => (float) $this->ph,
            'ppm' => $this->ppm,
            'status' => $this->status,
            'catatan' => $this->catatan,
        ];
    }
}
