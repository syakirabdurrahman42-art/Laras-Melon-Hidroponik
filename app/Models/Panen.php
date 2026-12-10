<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Panen extends Model
{
    protected $table = 'panen';

    public const KUALITAS = ['A' => 'A (Premium)', 'B' => 'B (Standar)', 'C' => 'C (Sortir)'];

    protected $fillable = [
        'budidaya_id', 'user_id', 'tanggal_panen', 'jumlah_buah',
        'berat_total_kg', 'kualitas', 'brix', 'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_panen' => 'date',
            'berat_total_kg' => 'decimal:2',
            'brix' => 'decimal:1',
        ];
    }

    public function budidaya()
    {
        return $this->belongsTo(Budidaya::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
