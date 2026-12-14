@extends('layouts.app')

@section('title', 'KMS Digital — ' . $balita->nama_balita)
@section('page_title', 'Kartu Menuju Sehat (KMS) Digital')

@push('head')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js"></script>
@endpush

@section('content')
    <div class="space-y-6">
        <!-- Bagian Atas: Kartu Profil Ringkas Balita -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 pb-5 border-b border-slate-200">
                <div>
                    <div class="flex flex-wrap items-center gap-2.5">
                        <h2 class="text-xl font-bold text-slate-800">{{ $balita->nama_balita }}</h2>
                        @if ($balita->jenis_kelamin === 'L')
                            <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                Laki-laki
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-pink-50 px-2.5 py-0.5 text-xs font-medium text-pink-700 ring-1 ring-inset ring-pink-600/20">
                                Perempuan
                            </span>
                        @endif

                        @if ($penimbanganTerakhir)
                            <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $penimbanganTerakhir->status_gizi_badge_class }}">
                                {{ $penimbanganTerakhir->status_gizi }}
                            </span>
                        @else
                            <span class="inline-flex items-center rounded-full bg-slate-100 px-2.5 py-0.5 text-xs font-medium text-slate-600">
                                Belum Ada Penimbangan
                            </span>
                        @endif
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        NIK: <span class="font-mono">{{ $balita->nik }}</span> &bull;
                        Usia Saat Ini: <strong class="text-slate-700">{{ $balita->usia_format }}</strong>
                    </p>
                </div>

                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ $waUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-green-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-green-700 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                        <span>Kirim Info ke WA Orang Tua</span>
                    </a>

                    <a
                        href="{{ route('balita.cetak-kms', $balita) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-slate-800 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-slate-900 transition"
                    >
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                        </svg>
                        <span>Cetak Kartu KMS (PDF)</span>
                    </a>

                    <a
                        href="{{ route('penimbangan.create', ['balita_id' => $balita->id]) }}"
                        class="inline-flex items-center gap-1.5 rounded-lg bg-emerald-600 px-3.5 py-2 text-xs font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
                    >
                        <span>+ Input Penimbangan</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mt-4 text-sm">
                <div>
                    <span class="block text-xs text-slate-400">Tanggal Lahir</span>
                    <span class="font-medium text-slate-800">{{ $balita->tanggal_lahir->translatedFormat('d F Y') }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-400">Nama Orang Tua</span>
                    <span class="font-medium text-slate-800">
                        Ibu {{ $balita->nama_ibu }}{{ $balita->nama_ayah ? ' / Ayah ' . $balita->nama_ayah : '' }}
                    </span>
                </div>
                <div>
                    <span class="block text-xs text-slate-400">No. WA Orang Tua</span>
                    <span class="font-mono font-medium text-slate-800">{{ $balita->no_wa_ortu }}</span>
                </div>
                <div>
                    <span class="block text-xs text-slate-400">Berat / Panjang Lahir</span>
                    <span class="font-medium text-slate-800">{{ $balita->berat_lahir }} kg / {{ $balita->panjang_lahir }} cm</span>
                </div>
            </div>
        </div>

        <!-- Bagian Tengah: Grafik KMS Digital (Chart.js) -->
        @php
            $labelsAll = $standarAntropometri->pluck('umur_bulan')->values();
            $sdMin3All = $standarAntropometri->pluck('sd_min_3')->map(fn ($v) => (float) $v)->values();
            $sdMin2All = $standarAntropometri->pluck('sd_min_2')->map(fn ($v) => (float) $v)->values();
            $medianAll = $standarAntropometri->pluck('median')->map(fn ($v) => (float) $v)->values();
            $sdPlus1All = $standarAntropometri->pluck('sd_plus_1')->map(fn ($v) => (float) $v)->values();
            $sdPlus2All = $standarAntropometri->pluck('sd_plus_2')->map(fn ($v) => (float) $v)->values();

            $bbByMonth = $balita->penimbangan->keyBy('umur_bulan');
            $beratAnakAll = $labelsAll->map(function ($bulan) use ($bbByMonth, $balita) {
                if ($bbByMonth->has($bulan)) {
                    return (float) $bbByMonth->get($bulan)->berat_badan;
                }
                if ((int) $bulan === 0) {
                    return (float) $balita->berat_lahir;
                }
                return null;
            })->values();
        @endphp

        <div
            class="bg-white rounded-xl border border-slate-200 shadow-sm p-6"
            x-data="kmsChartController({
                labels: @js($labelsAll),
                sdMin3: @js($sdMin3All),
                sdMin2: @js($sdMin2All),
                median: @js($medianAll),
                sdPlus1: @js($sdPlus1All),
                sdPlus2: @js($sdPlus2All),
                beratAnak: @js($beratAnakAll),
                namaBalita: @js($balita->nama_balita)
            })"
            x-init="initChart()"
        >
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-4">
                <div>
                    <h3 class="text-base font-semibold text-slate-800">Grafik Pertumbuhan KMS (BB/U)</h3>
                    <p class="text-xs text-slate-500">
                        Kurva standar Permenkes RI No. 2 Tahun 2020 ({{ $balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}) dibandingkan berat badan aktual anak.
                    </p>
                </div>
                <div class="inline-flex rounded-lg border border-slate-200 bg-slate-100 p-1 self-start">
                    <button
                        type="button"
                        @click="setRange(24)"
                        :class="maxBulan === 24 ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    >
                        0–24 Bulan
                    </button>
                    <button
                        type="button"
                        @click="setRange(60)"
                        :class="maxBulan === 60 ? 'bg-white text-emerald-700 shadow-sm' : 'text-slate-600 hover:text-slate-900'"
                        class="rounded-md px-3 py-1.5 text-xs font-semibold transition"
                    >
                        0–60 Bulan
                    </button>
                </div>
            </div>

            <div class="relative h-80 sm:h-96 w-full">
                <canvas x-ref="kmsCanvas"></canvas>
            </div>
        </div>

        <!-- Bagian Bawah: Tab Riwayat Penimbangan & Checklist Imunisasi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm" x-data="{ activeTab: 'penimbangan' }">
            <div class="border-b border-slate-200 px-6 flex items-center gap-6 overflow-x-auto">
                <button
                    type="button"
                    @click="activeTab = 'penimbangan'"
                    :class="activeTab === 'penimbangan' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="py-3.5 border-b-2 text-sm font-semibold whitespace-nowrap transition"
                >
                    Riwayat Penimbangan ({{ $balita->penimbangan->count() }})
                </button>
                <button
                    type="button"
                    @click="activeTab = 'imunisasi'"
                    :class="activeTab === 'imunisasi' ? 'border-emerald-600 text-emerald-700' : 'border-transparent text-slate-500 hover:text-slate-800'"
                    class="py-3.5 border-b-2 text-sm font-semibold whitespace-nowrap transition"
                >
                    Checklist Jadwal Imunisasi ({{ $balita->riwayatImunisasi->where('status', 'sudah')->count() }}/{{ $balita->riwayatImunisasi->count() }})
                </button>
            </div>

            <!-- Tab 1: Riwayat Penimbangan -->
            <div x-show="activeTab === 'penimbangan'" class="p-6">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Tanggal</th>
                                <th class="px-4 py-3">Usia</th>
                                <th class="px-4 py-3">Berat (kg)</th>
                                <th class="px-4 py-3">Tinggi (cm)</th>
                                <th class="px-4 py-3">Lingkar Kepala</th>
                                <th class="px-4 py-3">Status Gizi</th>
                                <th class="px-4 py-3">Catatan</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($balita->penimbangan->sortByDesc('tgl_timbang') as $p)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $p->tgl_timbang->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $p->umur_bulan }} bulan</td>
                                    <td class="px-4 py-3 whitespace-nowrap font-semibold text-slate-800">{{ number_format((float) $p->berat_badan, 2) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ number_format((float) $p->tinggi_badan, 1) }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $p->lingkar_kepala !== null ? number_format((float) $p->lingkar_kepala, 1) . ' cm' : '-' }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $p->status_gizi_badge_class }}">
                                            {{ $p->status_gizi }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-xs text-slate-600">{{ $p->catatan_kader ?? '-' }}</td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <form
                                            method="POST"
                                            action="{{ route('penimbangan.destroy', $p) }}"
                                            onsubmit="return confirm('Hapus catatan penimbangan tanggal {{ $p->tgl_timbang->format('d/m/Y') }}?');"
                                            class="inline"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="rounded-lg bg-red-50 px-2.5 py-1 text-xs font-semibold text-red-700 hover:bg-red-100 transition"
                                            >
                                                Hapus
                                            </button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-4 py-8 text-center text-slate-400">Belum ada riwayat penimbangan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tab 2: Checklist Jadwal Imunisasi -->
            <div x-show="activeTab === 'imunisasi'" class="p-6" style="display: none;">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Nama Vaksin</th>
                                <th class="px-4 py-3">Usia Wajib</th>
                                <th class="px-4 py-3">Jadwal Rencana</th>
                                <th class="px-4 py-3">Status</th>
                                <th class="px-4 py-3">Tgl Pelaksanaan</th>
                                <th class="px-4 py-3 text-right">Konfirmasi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($balita->riwayatImunisasi as $imun)
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3 font-medium text-slate-800">
                                        <div>{{ $imun->jenisImunisasi->nama_imunisasi }}</div>
                                        <div class="text-xs text-slate-400">{{ $imun->jenisImunisasi->kode_imunisasi }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $imun->jenisImunisasi->usia_wajib_bulan }} bulan</td>
                                    <td class="px-4 py-3 whitespace-nowrap">{{ $imun->tgl_rencana->translatedFormat('d M Y') }}</td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if ($imun->status === 'sudah')
                                            <span class="inline-flex rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-700 ring-1 ring-inset ring-emerald-600/20">
                                                Sudah
                                            </span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-50 px-2.5 py-0.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20">
                                                Dijadwalkan
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-slate-700">
                                        {{ $imun->tgl_pelaksanaan ? $imun->tgl_pelaksanaan->translatedFormat('d M Y') : '-' }}
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        @if ($imun->status === 'dijadwalkan')
                                            <form method="POST" action="{{ route('imunisasi.tandai-sudah', $imun) }}" class="inline-flex items-center gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <input
                                                    type="date"
                                                    name="tgl_pelaksanaan"
                                                    value="{{ now()->toDateString() }}"
                                                    max="{{ now()->toDateString() }}"
                                                    class="rounded-lg border border-slate-300 px-2 py-1 text-xs text-slate-700 focus:border-emerald-500 focus:outline-none"
                                                    required
                                                >
                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700 transition"
                                                >
                                                    Tandai Sudah Imunisasi
                                                </button>
                                            </form>
                                        @else
                                            <span class="text-xs text-slate-400">Tercatat</span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="px-4 py-8 text-center text-slate-400">Belum ada jadwal imunisasi.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    function kmsChartController(payload) {
        return {
            maxBulan: 24,
            chart: null,
            payload: payload,

            buildDatasets(limit) {
                const end = limit + 1;
                return [
                    {
                        label: '+2 SD (Batas Atas)',
                        data: this.payload.sdPlus2.slice(0, end),
                        borderColor: '#EF4444',
                        borderWidth: 1.5,
                        borderDash: [6, 4],
                        pointRadius: 0,
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: '+1 SD',
                        data: this.payload.sdPlus1.slice(0, end),
                        borderColor: '#F59E0B',
                        borderWidth: 1.5,
                        pointRadius: 0,
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Median (0 SD)',
                        data: this.payload.median.slice(0, end),
                        borderColor: '#10B981',
                        borderWidth: 2,
                        pointRadius: 0,
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: '-2 SD',
                        data: this.payload.sdMin2.slice(0, end),
                        borderColor: '#F59E0B',
                        borderWidth: 1.5,
                        pointRadius: 0,
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: '-3 SD (Batas Bawah)',
                        data: this.payload.sdMin3.slice(0, end),
                        borderColor: '#EF4444',
                        borderWidth: 1.5,
                        borderDash: [6, 4],
                        pointRadius: 0,
                        fill: false,
                        tension: 0.3,
                    },
                    {
                        label: 'Berat Badan ' + this.payload.namaBalita,
                        data: this.payload.beratAnak.slice(0, end),
                        borderColor: '#2563EB',
                        backgroundColor: '#2563EB',
                        borderWidth: 3.5,
                        pointRadius: 5,
                        pointHoverRadius: 7,
                        spanGaps: true,
                        fill: false,
                        tension: 0.2,
                    },
                ];
            },

            initChart() {
                const ctx = this.$refs.kmsCanvas.getContext('2d');
                const end = this.maxBulan + 1;

                this.chart = new Chart(ctx, {
                    type: 'line',
                    data: {
                        labels: this.payload.labels.slice(0, end),
                        datasets: this.buildDatasets(this.maxBulan),
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        interaction: {
                            mode: 'index',
                            intersect: false,
                        },
                        plugins: {
                            legend: {
                                position: 'bottom',
                                labels: {
                                    usePointStyle: true,
                                    boxWidth: 10,
                                    font: { size: 11 },
                                },
                            },
                            tooltip: {
                                callbacks: {
                                    title: (items) => 'Usia: ' + items[0].label + ' bulan',
                                    label: (ctx) => ctx.dataset.label + ': ' + (ctx.parsed.y !== null ? ctx.parsed.y + ' kg' : '-'),
                                },
                            },
                        },
                        scales: {
                            x: {
                                title: {
                                    display: true,
                                    text: 'Umur (Bulan)',
                                    font: { weight: 'bold' },
                                },
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.15)',
                                },
                            },
                            y: {
                                title: {
                                    display: true,
                                    text: 'Berat Badan (kg)',
                                    font: { weight: 'bold' },
                                },
                                beginAtZero: true,
                                grid: {
                                    color: 'rgba(148, 163, 184, 0.2)',
                                },
                            },
                        },
                    },
                });
            },

            setRange(limit) {
                this.maxBulan = limit;
                const end = limit + 1;
                this.chart.data.labels = this.payload.labels.slice(0, end);
                this.chart.data.datasets = this.buildDatasets(limit);
                this.chart.update();
            },
        };
    }
</script>
@endpush
