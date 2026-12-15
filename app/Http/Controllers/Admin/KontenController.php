<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KontenPublik;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\KontenRequest;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class KontenController extends Controller
{
    public function index(): View
    {
        return view('admin.konten.index', ['konten' => KontenPublik::orderBy('id')->get()]);
    }

    public function edit(KontenPublik $konten): View
    {
        return view('admin.konten.edit', ['item' => $konten]);
    }

    public function update(KontenRequest $request, KontenPublik $konten): RedirectResponse
    {
        $data = $request->validated();

        if ($request->hasFile('gambar')) {
            if ($konten->gambar) {
                Storage::disk('public')->delete($konten->gambar);
            }
            $data['gambar'] = $request->file('gambar')->store('konten', 'public');
        }

        $konten->update($data);

        return redirect()->route('admin.konten.index')->with('success', 'Konten publik diperbarui dan langsung tampil di Dashboard Publik.');
    }
}
