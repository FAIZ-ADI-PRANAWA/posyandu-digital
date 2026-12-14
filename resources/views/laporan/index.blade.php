@extends('layouts.app')

@section('title', 'Laporan Bulanan')
@section('page_title', 'Laporan Bulanan Posyandu')

@section('content')
    <div class="space-y-6">
        <!-- Filter Bulan & Tahun + Tombol Cetak PDF -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <form method="GET" action="{{ route('laporan.index') }}" class="flex flex-wrap items-center gap-3">
                <div>
                    <select
                        name="bulan"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" @selected($bulan === $m)>
                                {{ \Carbon\Carbon::createFromDate($tahun, $m, 1)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <select
                        name="tahun"
                        class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        @foreach ($daftarTahun as $th)
                            <option value="{{ $th }}" @selected($tahun === $th)>{{ $th }}</option>
                        @endforeach
                    </select>
                </div>

                <button
                    type="submit"
                    class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition"
                >
                    Tampilkan Laporan
                </button>
            </form>

            <a
                href="{{ route('laporan.cetak-pdf', ['bulan' => $bulan, 'tahun' => $tahun]) }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z" />
                </svg>
                <span>Cetak Laporan Bulanan (PDF)</span>
            </a>
        </div>

        <!-- Ringkasan Rekapitulasi -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Sasaran Balita (S)</p>
                <p class="text-3xl font-bold text-slate-800 mt-2">{{ $totalSasaran }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Balita Ditimbang (D)</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $jumlahDitimbang }}</p>
            </div>
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Partisipasi (D/S)</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $persentasePartisipasi }}%</p>
            </div>
        </div>

        <!-- Distribusi Status Gizi -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm p-5">
            <h3 class="text-sm font-semibold text-slate-800 mb-3">
                Distribusi Status Gizi — {{ $namaBulan }} {{ $tahun }}
            </h3>
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3">
                <div class="rounded-lg bg-red-50 border border-red-200 p-3.5">
                    <p class="text-xs font-medium text-red-700">Berat Badan Sangat Kurang</p>
                    <p class="text-2xl font-bold text-red-800 mt-1">{{ $rekapStatusGizi['Berat Badan Sangat Kurang'] }}</p>
                </div>
                <div class="rounded-lg bg-amber-50 border border-amber-200 p-3.5">
                    <p class="text-xs font-medium text-amber-700">Berat Badan Kurang</p>
                    <p class="text-2xl font-bold text-amber-800 mt-1">{{ $rekapStatusGizi['Berat Badan Kurang'] }}</p>
                </div>
                <div class="rounded-lg bg-emerald-50 border border-emerald-200 p-3.5">
                    <p class="text-xs font-medium text-emerald-700">Berat Badan Normal</p>
                    <p class="text-2xl font-bold text-emerald-800 mt-1">{{ $rekapStatusGizi['Berat Badan Normal'] }}</p>
                </div>
                <div class="rounded-lg bg-indigo-50 border border-indigo-200 p-3.5">
                    <p class="text-xs font-medium text-indigo-700">Risiko Berat Badan Lebih</p>
                    <p class="text-2xl font-bold text-indigo-800 mt-1">{{ $rekapStatusGizi['Risiko Berat Badan Lebih'] }}</p>
                </div>
            </div>
        </div>

        <!-- Tabel Detail Penimbangan Bulan Ini -->
        <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
            <div class="p-5 border-b border-slate-200">
                <h3 class="text-base font-semibold text-slate-800">
                    Detail Hasil Penimbangan ({{ $namaBulan }} {{ $tahun }})
                </h3>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                        <tr>
                            <th class="px-5 py-3">No</th>
                            <th class="px-5 py-3">Tanggal</th>
                            <th class="px-5 py-3">Nama Balita</th>
                            <th class="px-5 py-3">L/P</th>
                            <th class="px-5 py-3">Usia</th>
                            <th class="px-5 py-3">BB (kg)</th>
                            <th class="px-5 py-3">TB (cm)</th>
                            <th class="px-5 py-3">Status Gizi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($daftarPenimbangan as $index => $item)
                            <tr class="hover:bg-slate-50/70">
                                <td class="px-5 py-3 text-slate-500">{{ $index + 1 }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $item->tgl_timbang->translatedFormat('d M Y') }}</td>
                                <td class="px-5 py-3 font-semibold text-slate-800">
                                    <a href="{{ route('balita.show', $item->balita) }}" class="text-emerald-700 hover:underline">
                                        {{ $item->balita->nama_balita }}
                                    </a>
                                </td>
                                <td class="px-5 py-3">{{ $item->balita->jenis_kelamin }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">{{ $item->umur_bulan }} bln</td>
                                <td class="px-5 py-3 font-medium">{{ number_format((float) $item->berat_badan, 2) }}</td>
                                <td class="px-5 py-3">{{ number_format((float) $item->tinggi_badan, 1) }}</td>
                                <td class="px-5 py-3 whitespace-nowrap">
                                    <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $item->status_gizi_badge_class }}">
                                        {{ $item->status_gizi }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-5 py-10 text-center text-slate-400">
                                    Tidak ada data penimbangan pada bulan {{ $namaBulan }} {{ $tahun }}.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
