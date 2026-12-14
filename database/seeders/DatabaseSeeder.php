<?php

namespace Database\Seeders;

use App\Models\Balita;
use App\Models\JenisImunisasi;
use App\Models\Penimbangan;
use App\Models\RiwayatImunisasi;
use App\Models\StandarAntropometri;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Kader Admin
        User::create([
            'name' => 'Kader Posyandu Melati',
            'email' => 'kader@posyandu.test',
            'password' => Hash::make('password'),
        ]);

        // 2. Data Standar Antropometri BB/U (Permenkes RI No. 2 Tahun 2020)
        $this->call(StandarAntropometriSeeder::class);

        // 3. 7 Data Master Jenis Imunisasi Dasar Wajib
        $daftarImunisasi = [
            [
                'kode_imunisasi' => 'IMN-01',
                'nama_imunisasi' => 'HB-0',
                'usia_wajib_bulan' => 0,
                'keterangan' => 'Imunisasi Hepatitis B dosis pertama diberikan segera setelah lahir (< 24 jam).',
            ],
            [
                'kode_imunisasi' => 'IMN-02',
                'nama_imunisasi' => 'BCG & Polio 1',
                'usia_wajib_bulan' => 1,
                'keterangan' => 'Pencegahan Tuberkulosis (BCG) dan Polio tetes dosis pertama.',
            ],
            [
                'kode_imunisasi' => 'IMN-03',
                'nama_imunisasi' => 'DPT-HB-Hib 1 & Polio 2',
                'usia_wajib_bulan' => 2,
                'keterangan' => 'Dosis 1 untuk Difteri, Pertusis, Tetanus, Hepatitis B, Hib, serta Polio 2.',
            ],
            [
                'kode_imunisasi' => 'IMN-04',
                'nama_imunisasi' => 'DPT-HB-Hib 2 & Polio 3',
                'usia_wajib_bulan' => 3,
                'keterangan' => 'Dosis 2 vaksin pentavalen DPT-HB-Hib dan Polio tetes 3.',
            ],
            [
                'kode_imunisasi' => 'IMN-05',
                'nama_imunisasi' => 'DPT-HB-Hib 3, Polio 4 & IPV',
                'usia_wajib_bulan' => 4,
                'keterangan' => 'Dosis 3 DPT-HB-Hib, Polio tetes 4, dan suntikan Polio (IPV).',
            ],
            [
                'kode_imunisasi' => 'IMN-06',
                'nama_imunisasi' => 'Campak-Rubella (MR)',
                'usia_wajib_bulan' => 9,
                'keterangan' => 'Imunisasi Campak dan Rubella dosis dasar pada usia 9 bulan.',
            ],
            [
                'kode_imunisasi' => 'IMN-07',
                'nama_imunisasi' => 'DPT-HB-Hib Lanjutan & MR Lanjutan',
                'usia_wajib_bulan' => 18,
                'keterangan' => 'Imunisasi booster/lanjutan DPT-HB-Hib dan Campak-Rubella pada usia 18 bulan.',
            ],
        ];

        $masterImunisasi = [];
        foreach ($daftarImunisasi as $item) {
            $masterImunisasi[] = JenisImunisasi::create($item);
        }

        // 4. 3 Contoh Data Balita + Riwayat Penimbangan 4-5 Bulan Terakhir + Jadwal Imunisasi
        $today = Carbon::today();

        $contohBalita = [
            [
                'data' => [
                    'nik' => '3273011205250001',
                    'nama_balita' => 'Muhammad Arkan Pratama',
                    'jenis_kelamin' => 'L',
                    'tanggal_lahir' => $today->copy()->subMonths(7)->subDays(5)->toDateString(),
                    'nama_ibu' => 'Siti Aminah',
                    'nama_ayah' => 'Budi Pratama',
                    'no_wa_ortu' => '6281234567801',
                    'alamat' => 'Jl. Melati No. 12, RT 02/RW 04',
                    'berat_lahir' => 3.30,
                    'panjang_lahir' => 50.0,
                    'status_aktif' => true,
                ],
                // 5 bulan terakhir penimbangan (usia 3, 4, 5, 6, 7 bulan) - Berat Badan Normal
                'timbang' => [
                    ['months_ago' => 4, 'bb' => 6.20, 'tb' => 61.5, 'lk' => 40.5, 'catatan' => 'Pertumbuhan baik, ASI eksklusif.'],
                    ['months_ago' => 3, 'bb' => 6.90, 'tb' => 63.8, 'lk' => 41.4, 'catatan' => 'Kenaikan BB sesuai kurva hijau.'],
                    ['months_ago' => 2, 'bb' => 7.45, 'tb' => 65.5, 'lk' => 42.2, 'catatan' => 'Aktif dan responsif.'],
                    ['months_ago' => 1, 'bb' => 7.95, 'tb' => 67.2, 'lk' => 43.0, 'catatan' => 'Mulai MPASI bertahap.'],
                    ['months_ago' => 0, 'bb' => 8.40, 'tb' => 69.0, 'lk' => 43.6, 'catatan' => 'Nafsu makan baik, status gizi normal.'],
                ],
            ],
            [
                'data' => [
                    'nik' => '3273015401250002',
                    'nama_balita' => 'Aisyah Putri Rahmawati',
                    'jenis_kelamin' => 'P',
                    'tanggal_lahir' => $today->copy()->subMonths(11)->subDays(10)->toDateString(),
                    'nama_ibu' => 'Dewi Lestari',
                    'nama_ayah' => 'Hendra Wijaya',
                    'no_wa_ortu' => '6281234567802',
                    'alamat' => 'Jl. Kenanga No. 08, RT 01/RW 04',
                    'berat_lahir' => 2.95,
                    'panjang_lahir' => 48.5,
                    'status_aktif' => true,
                ],
                // 5 bulan terakhir penimbangan (usia 7, 8, 9, 10, 11 bulan) - Berat Badan Kurang (perlu perhatian)
                'timbang' => [
                    ['months_ago' => 4, 'bb' => 6.10, 'tb' => 64.0, 'lk' => 41.0, 'catatan' => 'BB di garis kuning, edukasi MPASI tinggi protein.'],
                    ['months_ago' => 3, 'bb' => 6.30, 'tb' => 65.2, 'lk' => 41.5, 'catatan' => 'Sempat batuk pilek, nafsu makan menurun.'],
                    ['months_ago' => 2, 'bb' => 6.45, 'tb' => 66.4, 'lk' => 42.0, 'catatan' => 'Pemberian PMT Posyandu.'],
                    ['months_ago' => 1, 'bb' => 6.75, 'tb' => 67.8, 'lk' => 42.4, 'catatan' => 'Mulai membaik, lanjutkan PMT.'],
                    ['months_ago' => 0, 'bb' => 7.05, 'tb' => 69.1, 'lk' => 42.9, 'catatan' => 'Berangsur naik menuju kurva normal.'],
                ],
            ],
            [
                'data' => [
                    'nik' => '3273012008240003',
                    'nama_balita' => 'Rizky Aditya Saputra',
                    'jenis_kelamin' => 'L',
                    'tanggal_lahir' => $today->copy()->subMonths(16)->subDays(3)->toDateString(),
                    'nama_ibu' => 'Rina Kartika',
                    'nama_ayah' => 'Agus Saputra',
                    'no_wa_ortu' => '6281234567803',
                    'alamat' => 'Jl. Anggrek No. 25, RT 03/RW 04',
                    'berat_lahir' => 3.45,
                    'panjang_lahir' => 51.0,
                    'status_aktif' => true,
                ],
                // 4 bulan terakhir penimbangan (usia 13, 14, 15, 16 bulan) - Berat Badan Normal
                'timbang' => [
                    ['months_ago' => 3, 'bb' => 9.80, 'tb' => 75.5, 'lk' => 45.2, 'catatan' => 'Pertumbuhan optimal.'],
                    ['months_ago' => 2, 'bb' => 10.10, 'tb' => 76.8, 'lk' => 45.6, 'catatan' => 'Sudah bisa berjalan lancar.'],
                    ['months_ago' => 1, 'bb' => 10.35, 'tb' => 78.0, 'lk' => 46.0, 'catatan' => 'Kondisi sehat.'],
                    ['months_ago' => 0, 'bb' => 10.65, 'tb' => 79.2, 'lk' => 46.3, 'catatan' => 'Tumbuh kembang sesuai usia.'],
                ],
            ],
        ];

        foreach ($contohBalita as $item) {
            $balita = Balita::create($item['data']);
            $tglLahir = Carbon::parse($balita->tanggal_lahir);

            // Buat jadwal imunisasi otomatis untuk balita
            foreach ($masterImunisasi as $imunisasi) {
                $tglRencana = $tglLahir->copy()->addMonths($imunisasi->usia_wajib_bulan);
                $sudahLewat = $tglRencana->lt($today->copy()->subWeeks(2));

                RiwayatImunisasi::create([
                    'balita_id' => $balita->id,
                    'jenis_imunisasi_id' => $imunisasi->id,
                    'tgl_rencana' => $tglRencana->toDateString(),
                    'tgl_pelaksanaan' => $sudahLewat ? $tglRencana->copy()->addDays(2)->toDateString() : null,
                    'status' => $sudahLewat ? 'sudah' : 'dijadwalkan',
                    'catatan' => $sudahLewat ? 'Sudah diberikan di Posyandu' : null,
                ]);
            }

            // Buat riwayat penimbangan 4-5 bulan terakhir
            foreach ($item['timbang'] as $t) {
                $tglTimbang = $today->copy()->subMonths($t['months_ago']);
                $umurBulan = min(60, (int) $tglLahir->diffInMonths($tglTimbang));

                $standar = StandarAntropometri::where('jenis_kelamin', $balita->jenis_kelamin)
                    ->where('umur_bulan', $umurBulan)
                    ->first();

                $bb = (float) $t['bb'];
                $statusGizi = 'Berat Badan Normal';
                if ($standar) {
                    if ($bb < (float) $standar->sd_min_3) {
                        $statusGizi = 'Berat Badan Sangat Kurang';
                    } elseif ($bb < (float) $standar->sd_min_2) {
                        $statusGizi = 'Berat Badan Kurang';
                    } elseif ($bb <= (float) $standar->sd_plus_1) {
                        $statusGizi = 'Berat Badan Normal';
                    } else {
                        $statusGizi = 'Risiko Berat Badan Lebih';
                    }
                }

                Penimbangan::create([
                    'balita_id' => $balita->id,
                    'tgl_timbang' => $tglTimbang->toDateString(),
                    'umur_bulan' => $umurBulan,
                    'berat_badan' => $bb,
                    'tinggi_badan' => $t['tb'],
                    'lingkar_kepala' => $t['lk'],
                    'status_gizi' => $statusGizi,
                    'catatan_kader' => $t['catatan'],
                ]);
            }
        }
    }
}
