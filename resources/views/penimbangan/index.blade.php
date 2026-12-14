@extends('layouts.app')

@section('title', 'Riwayat Penimbangan')
@section('page_title', 'Riwayat Penimbangan Bulanan')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <!-- Header & Actions -->
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Aktivitas Penimbangan Terbaru</h2>
                <p class="text-xs text-slate-500 mt-0.5">Pantau hasil penimbangan bulanan dan klasifikasi status gizi BB/U (Permenkes No. 2/2020).</p>
            </div>
            <a
                href="{{ route('penimbangan.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Input Penimbangan Baru</span>
            </a>
        </div>

        <!-- Filter & Search -->
        <div class="p-5 border-b border-slate-200 bg-slate-50/60">
            <form method="GET" action="{{ route('penimbangan.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama balita atau NIK..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>
                <div class="sm:w-48">
                    <input
                        type="month"
                        name="bulan"
                        value="{{ $bulan }}"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition"
                    >
                        Filter
                    </button>
                    @if ($search !== '' || $bulan !== '')
                        <a
                            href="{{ route('penimbangan.index') }}"
                            class="rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100 transition"
                        >
                            Reset
                        </a>
                    @endif
                </div>
            </form>
        </div>

        <!-- Table -->
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-200 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-5 py-3.5">Tanggal Timbang</th>
                        <th class="px-5 py-3.5">Nama Balita</th>
                        <th class="px-5 py-3.5">Umur</th>
                        <th class="px-5 py-3.5">Berat Badan</th>
                        <th class="px-5 py-3.5">Tinggi Badan</th>
                        <th class="px-5 py-3.5">Lingkar Kepala</th>
                        <th class="px-5 py-3.5">Status Gizi (BB/U)</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($penimbangan as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ $item->tgl_timbang->translatedFormat('d M Y') }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('balita.show', $item->balita) }}" class="font-semibold text-emerald-700 hover:underline">
                                    {{ $item->balita->nama_balita }}
                                </a>
                                <div class="text-xs text-slate-400">
                                    {{ $item->balita->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan' }}
                                </div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ $item->umur_bulan }} bulan
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap font-semibold text-slate-800">
                                {{ number_format((float) $item->berat_badan, 2) }} kg
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ number_format((float) $item->tinggi_badan, 1) }} cm
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap text-slate-700">
                                {{ $item->lingkar_kepala !== null ? number_format((float) $item->lingkar_kepala, 1) . ' cm' : '-' }}
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $item->status_gizi_badge_class }}">
                                    {{ $item->status_gizi }}
                                </span>
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('balita.show', $item->balita) }}"
                                        class="rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                                    >
                                        KMS
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('penimbangan.destroy', $item) }}"
                                        onsubmit="return confirm('Hapus catatan penimbangan {{ addslashes($item->balita->nama_balita) }} tanggal {{ $item->tgl_timbang->format('d/m/Y') }}?');"
                                        class="inline"
                                    >
                                        @csrf
                                        @method('DELETE')
                                        <button
                                            type="submit"
                                            class="rounded-lg bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 hover:bg-red-100 transition"
                                        >
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-5 py-10 text-center text-sm text-slate-500">
                                Belum ada data penimbangan yang sesuai dengan filter.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($penimbangan->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $penimbangan->links() }}
            </div>
        @endif
    </div>
@endsection
