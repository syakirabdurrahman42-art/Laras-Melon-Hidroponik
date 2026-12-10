<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\MonitoringRequest;
use App\Models\Budidaya;
use App\Models\Monitoring;
use App\Models\Pengaturan;
use App\Services\NotifikasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MonitoringController extends Controller
{
    public function __construct(private NotifikasiService $notifikasi)
    {
    }

    public function index(Request $request): View
    {
        $monitoring = Monitoring::with('budidaya')
            ->when($request->filled('budidaya_id'), fn ($q) => $q->where('budidaya_id', $request->integer('budidaya_id')))
            ->when($request->filled('status'), fn ($q) => $q->where('status', $request->status))
            ->latest('waktu_ukur')
            ->paginate(15)
            ->withQueryString();

        return view('panel.monitoring.index', [
            'monitoring' => $monitoring,
            'daftarBudidaya' => Budidaya::orderByDesc('tanggal_semai')->get(),
            'acuan' => $this->acuan(),
        ]);
    }

    public function create(): View
    {
        return view('panel.monitoring.create', [
            'item' => new Monitoring(['waktu_ukur' => now()]),
            'daftarBudidaya' => Budidaya::where('tahap', '!=', 'selesai')->orderByDesc('tanggal_semai')->get(),
            'acuan' => $this->acuan(),
        ]);
    }

    public function store(MonitoringRequest $request): RedirectResponse
    {
        $monitoring = Monitoring::create($request->validated() + ['user_id' => $request->user()->id]);
        $peringatan = $this->notifikasi->cekMonitoring($monitoring);

        return redirect()->route('panel.monitoring.index')->with(
            $peringatan ? 'error' : 'success',
            $peringatan ? 'Data tersimpan. Nilai di luar batas acuan, notifikasi peringatan dibuat.' : 'Data monitoring berhasil disimpan.'
        );
    }

    public function edit(Monitoring $monitoring): View
    {
        return view('panel.monitoring.edit', [
            'item' => $monitoring,
            'daftarBudidaya' => Budidaya::orderByDesc('tanggal_semai')->get(),
            'acuan' => $this->acuan(),
        ]);
    }

    public function update(MonitoringRequest $request, Monitoring $monitoring): RedirectResponse
    {
        $monitoring->update($request->validated());
        $this->notifikasi->cekMonitoring($monitoring->fresh());

        return redirect()->route('panel.monitoring.index')->with('success', 'Data monitoring diperbarui.');
    }

    public function destroy(Monitoring $monitoring): RedirectResponse
    {
        $monitoring->delete();

        return back()->with('success', 'Data monitoring dihapus.');
    }

    private function acuan(): array
    {
        return [
            'ph_min' => Pengaturan::nilai('ph_min', 5.5),
            'ph_max' => Pengaturan::nilai('ph_max', 6.5),
            'ppm_min' => Pengaturan::nilai('ppm_min', 800),
            'ppm_max' => Pengaturan::nilai('ppm_max', 1800),
        ];
    }
}
