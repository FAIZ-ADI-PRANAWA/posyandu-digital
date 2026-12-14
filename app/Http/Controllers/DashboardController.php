<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use App\Models\RiwayatImunisasi;
use Carbon\Carbon;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan halaman Dashboard utama Posyandu.
     */
    public function index(): View
    {
        $today = Carbon::today();
        $startOfMonth = $today->copy()->startOfMonth();
        $endOfMonth = $today->copy()->endOfMonth();

        $totalBalitaAktif = Balita::where('status_aktif', true)->count();

        $balitaDitimbangBulanIni = Penimbangan::whereBetween('tgl_timbang', [$startOfMonth, $endOfMonth])
            ->distinct('balita_id')
            ->count('balita_id');

        // Ambil balita aktif beserta penimbangan terakhirnya untuk mendeteksi status gizi kurang/sangat kurang
        $balitaPerluPemantauan = Balita::where('status_aktif', true)
            ->with(['penimbangan' => fn ($q) => $q->orderByDesc('tgl_timbang')->orderByDesc('id')])
            ->get()
            ->filter(function (Balita $balita) {
                $terakhir = $balita->penimbangan->first();

                return $terakhir && in_array($terakhir->status_gizi, [
                    'Berat Badan Kurang',
                    'Berat Badan Sangat Kurang',
                ], true);
            })
            ->values();

        $pengingatImunisasi = RiwayatImunisasi::with(['balita', 'jenisImunisasi'])
            ->where('status', 'dijadwalkan')
            ->whereHas('balita', fn ($q) => $q->where('status_aktif', true))
            ->whereDate('tgl_rencana', '<=', $endOfMonth)
            ->orderBy('tgl_rencana')
            ->get();

        return view('dashboard.index', compact(
            'totalBalitaAktif',
            'balitaDitimbangBulanIni',
            'balitaPerluPemantauan',
            'pengingatImunisasi',
            'today'
        ));
    }
}
