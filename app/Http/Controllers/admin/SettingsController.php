<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use App\Http\Requests\PengaturanRequest;
use Illuminate\View\View;

/** Use case: Mengelola Settings (batas acuan monitoring & waktu pengingat jadwal). */
class SettingsController extends Controller
{
    public function edit(): View
    {
        return view('admin.settings.edit', ['pengaturan' => Pengaturan::orderBy('id')->get()->keyBy('kunci')]);
    }

    public function update(PengaturanRequest $request): RedirectResponse
    {
        foreach ($request->validated() as $kunci => $nilai) {
            Pengaturan::where('kunci', $kunci)->update(['nilai' => $nilai]);
        }

        return back()->with('success', 'Pengaturan berhasil diperbarui.');
    }
}