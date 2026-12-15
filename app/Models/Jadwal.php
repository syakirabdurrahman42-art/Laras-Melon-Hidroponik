<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jadwal extends Model
{
    protected $table = 'jadwal';

    public const JENIS = ['Pemeriksaan Nutrisi', 'Pemeliharaan', 'Penyemaian', 'Pindah Tanam', 'Persiapan Panen', 'Panen', 'Lainnya'];

    protected $fillable = ['user_id', 'tanggal', 'jam', 'jenis_kegiatan', 'keterangan', 'selesai'];

    protected function casts(): array
    {
        return [
            'tanggal' => 'date',
            'selesai' => 'boolean',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
