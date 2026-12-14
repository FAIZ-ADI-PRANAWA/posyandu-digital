<?php

namespace App\Http\Controllers;

use App\Models\RiwayatImunisasi;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ImunisasiController extends Controller
{
    /**
     * Tampilkan daftar balita dengan jadwal imunisasi berstatus 'dijadwalkan'
     * pada bulan ini atau yang sudah terlewat.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $filterWaktu = $request->query('waktu', 'semua');

        $today = Carbon::today();
        $endOfMonth = $today->copy()->endOfMonth();

        $daftarJadwal = RiwayatImunisasi::with(['balita', 'jenisImunisasi'])
            ->where('status', 'dijadwalkan')
            ->whereHas('balita', fn ($q) => $q->where('status_aktif', true))
            ->when($filterWaktu === 'terlewat', function ($q) use ($today) {
                $q->whereDate('tgl_rencana', '<', $today);
            }, function ($q) use ($filterWaktu, $today, $endOfMonth) {
                if ($filterWaktu === 'bulan_ini') {
                    $q->whereBetween('tgl_rencana', [$today->copy()->startOfMonth(), $endOfMonth]);
                } else {
                    $q->whereDate('tgl_rencana', '<=', $endOfMonth);
                }
            })
            ->when($search !== '', function ($q) use ($search) {
                $q->whereHas('balita', function ($sub) use ($search) {
                    $sub->where('nama_balita', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->orderBy('tgl_rencana')
            ->paginate(12)
            ->withQueryString();

        return view('imunisasi.index', compact('daftarJadwal', 'search', 'filterWaktu', 'today'));
    }

    /**
     * Tandai riwayat imunisasi sudah dilaksanakan beserta tanggal pelaksanaannya.
     */
    public function tandaiSudah(Request $request, RiwayatImunisasi $riwayatImunisasi): RedirectResponse
    {
        $validated = $request->validate(
            [
                'tgl_pelaksanaan' => ['nullable', 'date', 'before_or_equal:today'],
                'catatan' => ['nullable', 'string', 'max:255'],
            ],
            [
                'tgl_pelaksanaan.date' => 'Format tanggal pelaksanaan tidak valid.',
                'tgl_pelaksanaan.before_or_equal' => 'Tanggal pelaksanaan tidak boleh melebihi hari ini.',
            ]
        );

        $riwayatImunisasi->update([
            'status' => 'sudah',
            'tgl_pelaksanaan' => $validated['tgl_pelaksanaan'] ?? now()->toDateString(),
            'catatan' => $validated['catatan'] ?? 'Sudah diberikan di Posyandu',
        ]);

        $namaBalita = $riwayatImunisasi->balita->nama_balita;
        $namaVaksin = $riwayatImunisasi->jenisImunisasi->nama_imunisasi;

        return back()->with('success', "Imunisasi {$namaVaksin} untuk {$namaBalita} berhasil ditandai sudah dilaksanakan.");
    }
}
