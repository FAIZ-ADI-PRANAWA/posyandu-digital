<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\Penimbangan;
use App\Models\StandarAntropometri;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PenimbanganController extends Controller
{
    /**
     * Tampilkan riwayat penimbangan terbaru dengan filter bulan dan pencarian nama balita.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $bulan = trim((string) $request->query('bulan', ''));

        $penimbangan = Penimbangan::with('balita')
            ->when($search !== '', function ($query) use ($search) {
                $query->whereHas('balita', function ($q) use ($search) {
                    $q->where('nama_balita', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when(preg_match('/^\d{4}-\d{2}$/', $bulan) === 1, function ($query) use ($bulan) {
                [$tahun, $bln] = explode('-', $bulan);
                $query->whereYear('tgl_timbang', (int) $tahun)
                    ->whereMonth('tgl_timbang', (int) $bln);
            })
            ->orderByDesc('tgl_timbang')
            ->orderByDesc('id')
            ->paginate(12)
            ->withQueryString();

        return view('penimbangan.index', compact('penimbangan', 'search', 'bulan'));
    }

    /**
     * Tampilkan form input penimbangan baru.
     */
    public function create(Request $request): View
    {
        $daftarBalita = Balita::where('status_aktif', true)
            ->orderBy('nama_balita')
            ->get();

        $selectedBalitaId = $request->query('balita_id');

        $standarAntropometri = StandarAntropometri::all()
            ->groupBy('jenis_kelamin')
            ->map(fn ($rows) => $rows->keyBy('umur_bulan')->map(fn ($r) => [
                'sd_min_3' => (float) $r->sd_min_3,
                'sd_min_2' => (float) $r->sd_min_2,
                'median' => (float) $r->median,
                'sd_plus_1' => (float) $r->sd_plus_1,
                'sd_plus_2' => (float) $r->sd_plus_2,
            ]));

        return view('penimbangan.create', compact('daftarBalita', 'selectedBalitaId', 'standarAntropometri'));
    }

    /**
     * Simpan hasil penimbangan baru (atau perbarui jika diminta) dengan klasifikasi status gizi otomatis.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'balita_id' => ['required', 'exists:balita,id'],
                'tgl_timbang' => ['required', 'date', 'before_or_equal:today'],
                'berat_badan' => ['required', 'numeric', 'min:0.5', 'max:50'],
                'tinggi_badan' => ['required', 'numeric', 'min:20', 'max:150'],
                'lingkar_kepala' => ['nullable', 'numeric', 'min:15', 'max:70'],
                'catatan_kader' => ['nullable', 'string', 'max:1000'],
            ],
            [
                'balita_id.required' => 'Pilih balita terlebih dahulu.',
                'balita_id.exists' => 'Data balita tidak ditemukan.',
                'tgl_timbang.required' => 'Tanggal penimbangan wajib diisi.',
                'tgl_timbang.date' => 'Format tanggal penimbangan tidak valid.',
                'tgl_timbang.before_or_equal' => 'Tanggal penimbangan tidak boleh melebihi hari ini.',
                'berat_badan.required' => 'Berat badan wajib diisi.',
                'berat_badan.numeric' => 'Berat badan harus berupa angka.',
                'berat_badan.min' => 'Berat badan minimal 0,5 kg.',
                'berat_badan.max' => 'Berat badan maksimal 50 kg.',
                'tinggi_badan.required' => 'Tinggi badan wajib diisi.',
                'tinggi_badan.numeric' => 'Tinggi badan harus berupa angka.',
                'tinggi_badan.min' => 'Tinggi badan minimal 20 cm.',
                'tinggi_badan.max' => 'Tinggi badan maksimal 150 cm.',
                'lingkar_kepala.numeric' => 'Lingkar kepala harus berupa angka.',
                'lingkar_kepala.min' => 'Lingkar kepala minimal 15 cm.',
                'lingkar_kepala.max' => 'Lingkar kepala maksimal 70 cm.',
            ]
        );

        $balita = Balita::findOrFail($validated['balita_id']);
        $tglLahir = Carbon::parse($balita->tanggal_lahir);
        $tglTimbang = Carbon::parse($validated['tgl_timbang']);

        if ($tglTimbang->lt($tglLahir)) {
            return back()
                ->withErrors(['tgl_timbang' => 'Tanggal penimbangan tidak boleh sebelum tanggal lahir balita.'])
                ->withInput();
        }

        $rawUmurBulan = (int) $tglLahir->diffInMonths($tglTimbang);
        $umurBulan = min(60, $rawUmurBulan);

        $existing = Penimbangan::where('balita_id', $balita->id)
            ->where('umur_bulan', $umurBulan)
            ->first();

        if ($existing && ! $request->boolean('update_if_exists')) {
            return back()
                ->withErrors([
                    'tgl_timbang' => "Data penimbangan untuk {$balita->nama_balita} pada usia {$umurBulan} bulan sudah tercatat. Centang opsi perbarui jika ingin menimpa data sebelumnya.",
                ])
                ->withInput();
        }

        $statusGizi = Penimbangan::klasifikasiStatusGizi(
            $balita->jenis_kelamin,
            $umurBulan,
            (float) $validated['berat_badan']
        );

        DB::transaction(function () use ($balita, $validated, $umurBulan, $rawUmurBulan, $statusGizi, $existing) {
            $payload = [
                'balita_id' => $balita->id,
                'tgl_timbang' => $validated['tgl_timbang'],
                'umur_bulan' => $umurBulan,
                'berat_badan' => $validated['berat_badan'],
                'tinggi_badan' => $validated['tinggi_badan'],
                'lingkar_kepala' => $validated['lingkar_kepala'] ?? null,
                'status_gizi' => $statusGizi,
                'catatan_kader' => $validated['catatan_kader'] ?? null,
            ];

            if ($existing) {
                $existing->update($payload);
            } else {
                Penimbangan::create($payload);
            }

            if ($rawUmurBulan > 60 && $balita->status_aktif) {
                $balita->update(['status_aktif' => false]);
            }
        });

        $pesan = $existing
            ? "Data penimbangan usia {$umurBulan} bulan berhasil diperbarui ({$statusGizi})."
            : "Hasil penimbangan berhasil disimpan ({$statusGizi}).";

        return redirect()
            ->route('balita.show', $balita)
            ->with('success', $pesan);
    }

    /**
     * Hapus data penimbangan.
     */
    public function destroy(Penimbangan $penimbangan): RedirectResponse
    {
        $penimbangan->delete();

        return back()->with('success', 'Data penimbangan berhasil dihapus.');
    }
}
