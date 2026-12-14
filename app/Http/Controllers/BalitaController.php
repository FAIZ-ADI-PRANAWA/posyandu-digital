<?php

namespace App\Http\Controllers;

use App\Models\Balita;
use App\Models\JenisImunisasi;
use App\Models\RiwayatImunisasi;
use App\Models\StandarAntropometri;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class BalitaController extends Controller
{
    /**
     * Tampilkan daftar balita dengan pencarian nama/NIK dan filter jenis kelamin.
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $jenisKelamin = $request->query('jenis_kelamin', '');

        $balita = Balita::query()
            ->when($search !== '', function ($query) use ($search) {
                $query->where(function ($sub) use ($search) {
                    $sub->where('nama_balita', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%");
                });
            })
            ->when(in_array($jenisKelamin, ['L', 'P'], true), function ($query) use ($jenisKelamin) {
                $query->where('jenis_kelamin', $jenisKelamin);
            })
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('balita.index', compact('balita', 'search', 'jenisKelamin'));
    }

    /**
     * Tampilkan form tambah balita baru.
     */
    public function create(): View
    {
        return view('balita.create');
    }

    /**
     * Simpan data balita baru dan buat jadwal imunisasi otomatis dalam transaksi database.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateBalita($request);
        $validated['no_wa_ortu'] = $this->normalizeWaNumber($validated['no_wa_ortu']);
        $validated['status_aktif'] = Carbon::parse($validated['tanggal_lahir'])->diffInMonths(now()) <= 60;

        DB::transaction(function () use ($validated) {
            $balita = Balita::create($validated);

            $tanggalLahir = Carbon::parse($balita->tanggal_lahir);
            $daftarImunisasi = JenisImunisasi::orderBy('usia_wajib_bulan')->get();

            foreach ($daftarImunisasi as $imunisasi) {
                RiwayatImunisasi::create([
                    'balita_id' => $balita->id,
                    'jenis_imunisasi_id' => $imunisasi->id,
                    'tgl_rencana' => $tanggalLahir->copy()->addMonths($imunisasi->usia_wajib_bulan)->toDateString(),
                    'status' => 'dijadwalkan',
                ]);
            }
        });

        return redirect()
            ->route('balita.index')
            ->with('success', 'Data balita berhasil ditambahkan dan jadwal imunisasi otomatis telah dibuat.');
    }

    /**
     * Tampilkan halaman Kartu Menuju Sehat (KMS) Digital, grafik pertumbuhan & checklist imunisasi.
     */
    public function show(Balita $balita): View
    {
        $balita->load([
            'penimbangan' => fn ($q) => $q->orderBy('umur_bulan')->orderBy('tgl_timbang'),
            'riwayatImunisasi' => fn ($q) => $q->with('jenisImunisasi')->orderBy('tgl_rencana'),
        ]);

        $standarAntropometri = StandarAntropometri::where('jenis_kelamin', $balita->jenis_kelamin)
            ->orderBy('umur_bulan')
            ->get();

        $penimbanganTerakhir = $balita->penimbangan->sortByDesc('tgl_timbang')->first();
        $imunisasiBerikutnya = $balita->riwayatImunisasi
            ->where('status', 'dijadwalkan')
            ->sortBy('tgl_rencana')
            ->first();

        $pesanWa = "Halo Ibu {$balita->nama_ibu}, berikut informasi tumbuh kembang *{$balita->nama_balita}* ({$balita->usia_format}) dari Posyandu Digital:\n";
        if ($penimbanganTerakhir) {
            $pesanWa .= "- Penimbangan terakhir ({$penimbanganTerakhir->tgl_timbang->translatedFormat('d M Y')}): BB {$penimbanganTerakhir->berat_badan} kg, TB {$penimbanganTerakhir->tinggi_badan} cm ({$penimbanganTerakhir->status_gizi}).\n";
        }
        if ($imunisasiBerikutnya) {
            $pesanWa .= "- Jadwal imunisasi berikutnya: *{$imunisasiBerikutnya->jenisImunisasi->nama_imunisasi}* pada {$imunisasiBerikutnya->tgl_rencana->translatedFormat('d M Y')}.\n";
        }
        $pesanWa .= 'Terima kasih atas kehadirannya di Posyandu.';

        $waUrl = "https://wa.me/{$balita->no_wa_ortu}?text=" . rawurlencode($pesanWa);

        return view('balita.show', compact(
            'balita',
            'standarAntropometri',
            'penimbanganTerakhir',
            'imunisasiBerikutnya',
            'waUrl'
        ));
    }

    /**
     * Cetak Kartu KMS (PDF) resmi berkop Posyandu.
     */
    public function cetakKms(Balita $balita)
    {
        $balita->load([
            'penimbangan' => fn ($q) => $q->orderBy('tgl_timbang'),
            'riwayatImunisasi' => fn ($q) => $q->with('jenisImunisasi')->orderBy('tgl_rencana'),
        ]);

        $pdf = Pdf::loadView('pdf.kms-balita', compact('balita'))
            ->setPaper('a4', 'portrait');

        return $pdf->stream("KMS-{$balita->nik}.pdf");
    }

    /**
     * Tampilkan form edit data balita.
     */
    public function edit(Balita $balita): View
    {
        return view('balita.edit', compact('balita'));
    }

    /**
     * Perbarui data balita.
     */
    public function update(Request $request, Balita $balita): RedirectResponse
    {
        $validated = $this->validateBalita($request, $balita);
        $validated['no_wa_ortu'] = $this->normalizeWaNumber($validated['no_wa_ortu']);
        $validated['status_aktif'] = $request->boolean('status_aktif', true);

        $balita->update($validated);

        return redirect()
            ->route('balita.index')
            ->with('success', 'Data balita berhasil diperbarui.');
    }

    /**
     * Hapus data balita.
     */
    public function destroy(Balita $balita): RedirectResponse
    {
        $nama = $balita->nama_balita;
        $balita->delete();

        return redirect()
            ->route('balita.index')
            ->with('success', "Data balita {$nama} berhasil dihapus.");
    }

    /**
     * Validasi input form tambah/edit balita dengan pesan Bahasa Indonesia.
     */
    private function validateBalita(Request $request, ?Balita $balita = null): array
    {
        $nikUniqueRule = Rule::unique('balita', 'nik');
        if ($balita) {
            $nikUniqueRule->ignore($balita->id);
        }

        return $request->validate(
            [
                'nik' => ['required', 'digits:16', $nikUniqueRule],
                'nama_balita' => ['required', 'string', 'max:255'],
                'jenis_kelamin' => ['required', Rule::in(['L', 'P'])],
                'tanggal_lahir' => ['required', 'date', 'before_or_equal:today'],
                'nama_ibu' => ['required', 'string', 'max:255'],
                'nama_ayah' => ['nullable', 'string', 'max:255'],
                'no_wa_ortu' => ['required', 'string', 'min:9', 'max:20', 'regex:/^[0-9+\-\s]+$/'],
                'alamat' => ['required', 'string'],
                'berat_lahir' => ['required', 'numeric', 'min:0.5', 'max:9.99'],
                'panjang_lahir' => ['required', 'numeric', 'min:20', 'max:99.9'],
            ],
            [
                'nik.required' => 'NIK wajib diisi.',
                'nik.digits' => 'NIK harus terdiri dari tepat 16 digit angka.',
                'nik.unique' => 'NIK sudah terdaftar pada data balita lain.',
                'nama_balita.required' => 'Nama balita wajib diisi.',
                'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
                'jenis_kelamin.in' => 'Jenis kelamin tidak valid.',
                'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
                'tanggal_lahir.date' => 'Format tanggal lahir tidak valid.',
                'tanggal_lahir.before_or_equal' => 'Tanggal lahir tidak boleh melebihi hari ini.',
                'nama_ibu.required' => 'Nama ibu wajib diisi.',
                'no_wa_ortu.required' => 'Nomor WhatsApp orang tua wajib diisi.',
                'no_wa_ortu.min' => 'Nomor WhatsApp minimal 9 karakter.',
                'no_wa_ortu.regex' => 'Nomor WhatsApp hanya boleh berisi angka.',
                'alamat.required' => 'Alamat wajib diisi.',
                'berat_lahir.required' => 'Berat lahir wajib diisi.',
                'berat_lahir.numeric' => 'Berat lahir harus berupa angka.',
                'berat_lahir.min' => 'Berat lahir minimal 0,5 kg.',
                'berat_lahir.max' => 'Berat lahir maksimal 9,99 kg.',
                'panjang_lahir.required' => 'Panjang lahir wajib diisi.',
                'panjang_lahir.numeric' => 'Panjang lahir harus berupa angka.',
                'panjang_lahir.min' => 'Panjang lahir minimal 20 cm.',
                'panjang_lahir.max' => 'Panjang lahir maksimal 99,9 cm.',
            ]
        );
    }

    /**
     * Normalisasi nomor WhatsApp agar selalu berawalan 62 (misal 0812... -> 62812...).
     */
    private function normalizeWaNumber(string $number): string
    {
        $digits = preg_replace('/\D+/', '', $number) ?? '';

        if (str_starts_with($digits, '0')) {
            return '62' . substr($digits, 1);
        }

        if (str_starts_with($digits, '8')) {
            return '62' . $digits;
        }

        return $digits;
    }
}
