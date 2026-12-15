<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budidaya extends Model
{
    protected $table = 'budidaya';

    public const TAHAP = ['penyemaian', 'vegetatif', 'pembungaan', 'pembuahan', 'panen', 'selesai'];

    protected $fillable = [
        'user_id', 'kode', 'varietas', 'tanggal_semai', 'jumlah_bibit',
        'bibit_lolos_seleksi', 'tanggal_tanam', 'tahap', 'perkembangan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_semai' => 'date',
            'tanggal_tanam' => 'date',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function monitoring()
    {
        return $this->hasMany(Monitoring::class);
    }

    public function panen()
    {
        return $this->hasMany(Panen::class);
    }

    public function label(): string
    {
        return $this->kode.' - '.$this->varietas;
    }
}
