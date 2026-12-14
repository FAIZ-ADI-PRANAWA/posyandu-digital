<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LaporanController extends Controller
{
    /**
     * Tampilkan halaman Laporan Bulanan Posyandu berdasarkan filter bulan dan tahun.
     */
    public function index(Request $request): View
    {
        $data = $this->buildLaporanData($request);

        return view('laporan.index', $data);
    }

    /**
     * Cetak Laporan Bulanan Posyandu dalam format PDF.
     */
    public function cetakPdf(Request $request)
    {
        $data = $this->buildLaporanData($request);

        $pdf = Pdf::loadView('pdf.laporan-bulanan', $data)
            ->setPaper('a4', 'portrait');

        return $pdf->stream("Laporan-Posyandu-{$data['tahun']}-" . str_pad((string) $data['bulan'], 2, '0', STR_PAD_LEFT) . '.pdf');
    }

    /**
     * Susun data rekapitulasi dan detail penimbangan bulanan.
     */
    private function buildLaporanData(Request $request): array
    {
        $bulan = (int) $request->query('bulan', now()->month);
        $tahun = (int) $request->query('tahun', now()->year);

        if ($bulan < 1 || $bulan > 12) {
            $bulan = now()->month;
        }
        if ($tahun < 2000 || $tahun > 2100) {
            $tahun = now()->year;
        }

        $namaBulan = Carbon::createFromDate($tahun, $bulan, 1)->translatedFormat('F');

        $daftarPenimbangan = Penimbangan::with('balita')
            ->whereYear('tgl_timbang', $tahun)
            ->whereMonth('tgl_timbang', $bulan)
            ->orderBy('tgl_timbang')
            ->get();

        $totalSasaran = Balita::where('status_aktif', true)->count();
        $jumlahDitimbang = $daftarPenimbangan->pluck('balita_id')->unique()->count();
        $persentasePartisipasi = $totalSasaran > 0
            ? round(($jumlahDitimbang / $totalSasaran) * 100, 1)
            : 0;

        $rekapStatusGizi = [
            'Berat Badan Sangat Kurang' => $daftarPenimbangan->where('status_gizi', 'Berat Badan Sangat Kurang')->count(),
            'Berat Badan Kurang' => $daftarPenimbangan->where('status_gizi', 'Berat Badan Kurang')->count(),
            'Berat Badan Normal' => $daftarPenimbangan->where('status_gizi', 'Berat Badan Normal')->count(),
            'Risiko Berat Badan Lebih' => $daftarPenimbangan->where('status_gizi', 'Risiko Berat Badan Lebih')->count(),
        ];

        $daftarTahun = range(now()->year, max(2020, now()->year - 5));

        return compact(
            'bulan',
            'tahun',
            'namaBulan',
            'daftarTahun',
            'daftarPenimbangan',
            'totalSasaran',
            'jumlahDitimbang',
            'persentasePartisipasi',
            'rekapStatusGizi'
        );
    }
}
