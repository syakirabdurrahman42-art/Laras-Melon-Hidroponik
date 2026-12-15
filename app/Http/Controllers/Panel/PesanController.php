<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Pesan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Use case: Melihat dan Mengelola Pesan Masuk (dari fitur Hubungi Pemilik). */
class PesanController extends Controller
{
    public function index(Request $request): View
    {
        $pesan = Pesan::when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->when($request->filled('keperluan'), fn ($q) => $q->where('keperluan', $request->keperluan))
            ->latest()
            ->paginate(15)
            ->withQueryString();

        return view('panel.pesan.index', ['pesan' => $pesan, 'status' => Pesan::STATUS, 'keperluan' => Pesan::KEPERLUAN]);
    }

    public function show(Pesan $pesan): View
    {
        if ($pesan->status === 'belum_dibaca') {
            $pesan->update(['status' => 'dibaca', 'dibaca_at' => now()]);
        }

        return view('panel.pesan.show', ['item' => $pesan]);
    }

    public function selesai(Pesan $pesan): RedirectResponse
    {
        $pesan->update(['status' => 'selesai']);

        return redirect()->route('panel.pesan.index')->with('success', 'Pesan ditandai sudah ditindaklanjuti.');
    }

    public function destroy(Pesan $pesan): RedirectResponse
    {
        $pesan->delete();

        return redirect()->route('panel.pesan.index')->with('success', 'Pesan dihapus.');
    }
}
