<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KontenPublik extends Model
{
    protected $table = 'konten_publik';

    protected $fillable = ['kunci', 'judul', 'isi', 'gambar'];

    /** Mengambil semua konten dalam bentuk koleksi berindeks kunci. */
    public static function semua()
    {
        return static::all()->keyBy('kunci');
    }
}
