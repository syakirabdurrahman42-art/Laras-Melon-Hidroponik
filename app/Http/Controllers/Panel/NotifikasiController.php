<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Notifikasi;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

/** Use case: Melihat Notifikasi Peringatan. */
class NotifikasiController extends Controller
{
    public function index(NotifikasiService $service): View
    {
        $service->cekJadwal();

        return view('panel.notifikasi.index', [
            'notifikasi' => Notifikasi::latest()->paginate(20),
        ]);
    }

    public function baca(Notifikasi $notifikasi): RedirectResponse
    {
        $notifikasi->update(['dibaca_at' => now()]);

        return back();
    }

    public function bacaSemua(): RedirectResponse
    {
        Notifikasi::belumDibaca()->update(['dibaca_at' => now()]);

        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
