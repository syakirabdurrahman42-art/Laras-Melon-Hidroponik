<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Http\Requests\LaporanRequest;
use App\Services\LaporanService;
use Illuminate\Support\Carbon;
use Symfony\Component\HttpFoundation\StreamedResponse;

/** Use case: Melihat Laporan Data dan Riwayat Data (filter + unduh). */
class LaporanController extends Controller
{
    public function index(LaporanRequest $request, LaporanService $laporan)
    {
        $kategori = $request->input('kategori', 'monitoring');
        $dari = Carbon::parse($request->input('dari', now()->startOfMonth()))->startOfDay();
        $sampai = Carbon::parse($request->input('sampai', now()))->endOfDay();
        [$kolom, $baris] = $laporan->ambil($kategori, $dari, $sampai);

        if ($request->input('unduh') === 'excel') {
            return $this->unduhCsv("laporan-{$kategori}-{$dari->format('Ymd')}-{$sampai->format('Ymd')}.csv", $kolom, $baris);
        }

        return view('panel.laporan.index', compact('kategori', 'dari', 'sampai', 'kolom', 'baris') + [
            'daftarKategori' => LaporanService::KATEGORI,
            'cetak' => $request->input('unduh') === 'pdf',
        ]);
    }

    /** CSV dengan pemisah titik koma agar langsung terbuka rapi di Microsoft Excel (format Indonesia). */
    private function unduhCsv(string $nama, array $kolom, array $baris): StreamedResponse
    {
        return response()->streamDownload(function () use ($kolom, $baris) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");
            fputcsv($out, $kolom, ';');
            foreach ($baris as $row) {
                fputcsv($out, $row, ';');
            }
            fclose($out);
        }, $nama, ['Content-Type' => 'text/csv; charset=UTF-8']);
    }
}
