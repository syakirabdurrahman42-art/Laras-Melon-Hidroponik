<?php

namespace App\Http\Controllers;

use App\Http\Requests\KirimPesanRequest;
use App\Models\KontenPublik;
use App\Models\Pesan;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Use case Masyarakat: Menghubungi Pemilik. Pesan masuk ke menu Pesan Masuk. */
class HubungiPemilikController extends Controller
{
    public function create(): View
    {
        return view('publik.hubungi', [
            'konten' => KontenPublik::semua(),
            'keperluan' => Pesan::KEPERLUAN,
        ]);
    }

    public function store(KirimPesanRequest $request): RedirectResponse
    {
        Pesan::create($request->validated() + ['status' => 'belum_dibaca']);

        return redirect()->route('publik.hubungi')
            ->with('success', 'Pesan berhasil dikirim. Pemilik akan menghubungi Anda melalui kontak yang dicantumkan.');
    }
}
