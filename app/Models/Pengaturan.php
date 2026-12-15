<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    protected $table = 'pengaturan';

    protected $fillable = ['kunci', 'nilai', 'label'];

    /** Ambil nilai pengaturan berdasarkan kunci, contoh: Pengaturan::nilai('ph_min', 5.5) */
    public static function nilai(string $kunci, mixed $default = null): mixed
    {
        return static::where('kunci', $kunci)->value('nilai') ?? $default;
    }
}
