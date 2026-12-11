<?php

namespace App\Http\Controllers;

use App\Models\KontenPublik;
use Illuminate\View\View;

/** Use case Masyarakat: Melihat Dashboard Publik & Melihat Tentang Kami (tanpa login). */
class PublikController extends Controller
{
    public function index(): View
    {
        return view('publik.index', ['konten' => KontenPublik::semua()]);
    }

    public function tentangKami(): View
    {
        return view('publik.tentang', ['konten' => KontenPublik::semua()]);
    }
}
