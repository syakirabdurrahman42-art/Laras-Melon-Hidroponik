<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\BudidayaRequest;
use App\Models\Budidaya;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

/** Use case: Mengelola Data Budidaya (CRUD). */
class BudidayaController extends Controller
{
    public function index(Request $request): View
    {
        $budidaya = Budidaya::withCount(['monitoring', 'panen'])
            ->when($request->filled('q'), fn ($q) => $q->where(fn ($s) => $s
                ->where('kode', 'like', '%'.$request->q.'%')
                ->orWhere('varietas', 'like', '%'.$request->q.'%')))
            ->when($request->filled('tahap'), fn ($q) => $q->where('tahap', $request->tahap))
            ->latest('tanggal_semai')
            ->paginate(10)
            ->withQueryString();

        return view('panel.budidaya.index', ['budidaya' => $budidaya, 'tahap' => Budidaya::TAHAP]);
    }

    public function create(): View
    {
        return view('panel.budidaya.create', ['item' => new Budidaya(), 'tahap' => Budidaya::TAHAP]);
    }

    public function store(BudidayaRequest $request): RedirectResponse
    {
        Budidaya::create($request->validated() + ['user_id' => $request->user()->id]);

        return redirect()->route('panel.budidaya.index')->with('success', 'Data budidaya berhasil disimpan.');
    }

    public function show(Budidaya $budidaya): View
    {
        $budidaya->load(['monitoring' => fn ($q) => $q->latest('waktu_ukur'), 'panen' => fn ($q) => $q->latest('tanggal_panen')]);

        return view('panel.budidaya.show', ['item' => $budidaya]);
    }

    public function edit(Budidaya $budidaya): View
    {
        return view('panel.budidaya.edit', ['item' => $budidaya, 'tahap' => Budidaya::TAHAP]);
    }

    public function update(BudidayaRequest $request, Budidaya $budidaya): RedirectResponse
    {
        $budidaya->update($request->validated());

        return redirect()->route('panel.budidaya.index')->with('success', 'Data budidaya berhasil diperbarui.');
    }

    public function destroy(Budidaya $budidaya): RedirectResponse
    {
        if ($budidaya->panen()->exists()) {
            return back()->with('error', 'Budidaya sudah memiliki data panen sehingga tidak dapat dihapus. Ubah tahapnya menjadi "selesai".');
        }

        $budidaya->delete();

        return back()->with('success', 'Data budidaya dihapus.');
    }
}
