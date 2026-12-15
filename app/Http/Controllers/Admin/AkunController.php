<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\AkunRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;


class AkunController extends Controller
{
    public function index(Request $request): View
    {
        $akun = User::when($request->filled('q'), fn ($q) => $q->where(fn ($s) => $s
                ->where('name', 'like', '%'.$request->q.'%')
                ->orWhere('username', 'like', '%'.$request->q.'%')))
            ->orderBy('role')->orderBy('name')
            ->paginate(15)->withQueryString();

        return view('admin.akun.index', ['akun' => $akun]);
    }

    public function create(): View
    {
        return view('admin.akun.create', ['item' => new User(['role' => 'pengelola', 'is_active' => true]), 'roles' => User::ROLES]);
    }

    public function store(AkunRequest $request): RedirectResponse
    {
        User::create($request->validated() + ['is_active' => true]);

        return redirect()->route('admin.akun.index')
            ->with('success', 'Akun berhasil dibuat. Sampaikan username dan kata sandi awal kepada pemilik akun.');
    }

    public function edit(User $akun): View
    {
        return view('admin.akun.edit', ['item' => $akun, 'roles' => User::ROLES]);
    }

    public function update(AkunRequest $request, User $akun): RedirectResponse
    {
        $data = $request->validated();
        if (blank($data['password'] ?? null)) {
            unset($data['password']); // kata sandi tidak diubah bila dikosongkan
        }
        $data['is_active'] = $request->boolean('is_active');

        if ($akun->is($request->user()) && ($data['role'] !== 'admin' || ! $data['is_active'])) {
            return back()->with('error', 'Anda tidak dapat menurunkan peran atau menonaktifkan akun sendiri.');
        }

        $akun->update($data);

        return redirect()->route('admin.akun.index')->with('success', 'Akun berhasil diperbarui.');
    }

    public function destroy(Request $request, User $akun): RedirectResponse
    {
        if ($akun->is($request->user())) {
            return back()->with('error', 'Akun yang sedang dipakai tidak dapat dihapus.');
        }

        $akun->delete();

        return back()->with('success', 'Akun dihapus.');
    }
}
