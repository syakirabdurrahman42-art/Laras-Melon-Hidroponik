<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\JadwalRequest;
use App\Models\Jadwal;
use App\Models\Notifikasi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Use case: Mengelola Kalender Penjadwalan (CRUD). */
class JadwalController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate(['bulan' => ['nullable', 'date_format:Y-m'], 'tanggal' => ['nullable', 'date_format:Y-m-d']]);
        $bulan = $request->filled('bulan') ? Carbon::createFromFormat('Y-m', $request->bulan)->startOfMonth() : now()->startOfMonth();

        $jadwal = Jadwal::whereBetween('tanggal', [$bulan, $bulan->copy()->endOfMonth()])
            ->orderBy('tanggal')->orderBy('jam')->get();

        return view('panel.jadwal.index', [
            'bulan' => $bulan,
            'jadwal' => $jadwal,
            'perTanggal' => $jadwal->groupBy(fn ($j) => $j->tanggal->format('Y-m-d')),
            'tanggalDipilih' => $request->input('tanggal', today()->format('Y-m-d')),
            'jenis' => Jadwal::JENIS,
        ]);
    }

    public function store(JadwalRequest $request): RedirectResponse
    {
        Jadwal::create($request->validated() + ['user_id' => $request->user()->id]);

        return back()->with('success', 'Jadwal kegiatan disimpan.');
    }

    public function edit(Jadwal $jadwal): View
    {
        return view('panel.jadwal.edit', ['item' => $jadwal, 'jenis' => Jadwal::JENIS]);
    }

    public function update(JadwalRequest $request, Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update($request->validated());
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete(); // pengingat dibuat ulang bila perlu

        return redirect()->route('panel.jadwal.index', ['bulan' => $jadwal->tanggal->format('Y-m')])->with('success', 'Jadwal diperbarui.');
    }

    public function toggle(Jadwal $jadwal): RedirectResponse
    {
        $jadwal->update(['selesai' => ! $jadwal->selesai]);
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete();

        return back()->with('success', $jadwal->selesai ? 'Jadwal ditandai selesai.' : 'Jadwal ditandai belum selesai.');
    }

    public function destroy(Jadwal $jadwal): RedirectResponse
    {
        Notifikasi::whereIn('sumber_key', ['jadwal-'.$jadwal->id, 'terlewat-'.$jadwal->id])->delete();
        $jadwal->delete();

        return back()->with('success', 'Jadwal dihapus.');
    }
}
