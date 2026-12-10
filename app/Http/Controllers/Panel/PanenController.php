<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\PanenRequest;
use App\Models\Budidaya;
use App\Models\Panen;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Use case: Mengelola Data Panen (CRUD). */
class PanenController extends Controller
{
    public function index(Request $request): View
    {
        $panen = Panen::with('budidaya')
            ->when($request->filled('budidaya_id'), fn ($q) => $q->where('budidaya_id', $request->integer('budidaya_id')))
            ->when($request->filled('kualitas'), fn ($q) => $q->where('kualitas', $request->kualitas))
            ->latest('tanggal_panen')
            ->paginate(15)
            ->withQueryString();

        return view('panel.panen.index', [
            'panen' => $panen,
            'daftarBudidaya' => Budidaya::orderByDesc('tanggal_semai')->get(),
            'kualitas' => Panen::KUALITAS,
        ]);
    }

    public function create(): View
    {
        return view('panel.panen.create', [
            'item' => new Panen(['tanggal_panen' => today()]),
            'daftarBudidaya' => Budidaya::orderByDesc('tanggal_semai')->get(),
            'kualitas' => Panen::KUALITAS,
        ]);
    }

    public function store(PanenRequest $request): RedirectResponse
    {
        Panen::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('panel.panen.index')->with('success', 'Data panen berhasil disimpan.');
    }

    public function edit(Panen $panen): View
    {
        return view('panel.panen.edit', [
            'item' => $panen,
            'daftarBudidaya' => Budidaya::orderByDesc('tanggal_semai')->get(),
            'kualitas' => Panen::KUALITAS,
        ]);
    }

    public function update(PanenRequest $request, Panen $panen): RedirectResponse
    {
        $panen->update($request->validated());

        return redirect()->route('panel.panen.index')->with('success', 'Data panen diperbarui.');
    }

    public function destroy(Panen $panen): RedirectResponse
    {
        $panen->delete();

        return back()->with('success', 'Data panen dihapus.');
    }
}
