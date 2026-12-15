<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pesan extends Model
{
    protected $table = 'pesan';

    public const KEPERLUAN = ['Penelitian', 'PKL', 'Kunjungan', 'Pembelian', 'Lainnya'];

    public const STATUS = [
        'belum_dibaca' => 'Belum dibaca',
        'dibaca' => 'Dibaca',
        'selesai' => 'Selesai ditindaklanjuti',
    ];

    protected $fillable = ['nama', 'instansi', 'kontak', 'keperluan', 'isi', 'status', 'dibaca_at'];

    protected function casts(): array
    {
        return ['dibaca_at' => 'datetime'];
    }

    public function statusLabel(): string
    {
        return self::STATUS[$this->status] ?? $this->status;
    }
}
