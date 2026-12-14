@extends('layouts.app')

@section('title', 'Jadwal Imunisasi')
@section('page_title', 'Jadwal Imunisasi Balita')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <!-- Header -->
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Daftar Imunisasi Jatuh Tempo &amp; Terlewat</h2>
                <p class="text-xs text-slate-500 mt-0.5">
                    Menampilkan jadwal imunisasi berstatus <strong>Dijadwalkan</strong> untuk bulan ini atau yang sudah melewati tanggal rencana.
                </p>
            </div>
        </div>

        <!-- Filter & Search -->
        <div class="p-5 border-b border-slate-200 bg-slate-50/60">
            <form method="GET" action="{{ route('imunisasi.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari nama balita atau NIK..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>
                <div class="sm:w-56">
                    <select
                        name="waktu"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        <option value="semua" @selected($filterWaktu === 'semua')>Bulan Ini &amp; Terlewat</option>
                        <option value="terlewat" @selected($filterWaktu === 'terlewat')>Sudah Terlewat Saja</option>
                        <option value="bulan_ini" @selected($filterWaktu === 'bulan_ini')>Jatuh Tempo Bulan Ini</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition"
                    >
                        Filter
                    </button>
                    @if ($search !== '' || $filterWaktu !== 'semua')
                        <a
                            href="{{ route('imunisasi.index') }}"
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
                        <th class="px-5 py-3.5">Nama Balita</th>
                        <th class="px-5 py-3.5">Orang Tua &amp; WA</th>
                        <th class="px-5 py-3.5">Vaksin</th>
                        <th class="px-5 py-3.5">Jadwal Rencana</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($daftarJadwal as $item)
                        @php
                            $terlewat = $item->tgl_rencana->lt($today);
                            $pesanWa = "Halo Ibu {$item->balita->nama_ibu}, kami dari Posyandu Digital mengingatkan bahwa *{$item->balita->nama_balita}* memiliki jadwal imunisasi *{$item->jenisImunisasi->nama_imunisasi}* pada tanggal *{$item->tgl_rencana->translatedFormat('d F Y')}*. Mohon kehadirannya di Posyandu. Terima kasih.";
                            $waUrl = "https://wa.me/{$item->balita->no_wa_ortu}?text=" . rawurlencode($pesanWa);
                        @endphp
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <a href="{{ route('balita.show', $item->balita) }}" class="font-semibold text-emerald-700 hover:underline">
                                    {{ $item->balita->nama_balita }}
                                </a>
                                <div class="text-xs text-slate-400">{{ $item->balita->usia_format }}</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="text-slate-700">Ibu {{ $item->balita->nama_ibu }}</div>
                                <div class="font-mono text-xs text-slate-400">{{ $item->balita->no_wa_ortu }}</div>
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-medium text-slate-800">{{ $item->jenisImunisasi->nama_imunisasi }}</div>
                                <div class="text-xs text-slate-400">Target usia {{ $item->jenisImunisasi->usia_wajib_bulan }} bulan</div>
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="text-slate-800">{{ $item->tgl_rencana->translatedFormat('d M Y') }}</div>
                                @if ($terlewat)
                                    <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-[11px] font-semibold text-red-700">
                                        Terlewat
                                    </span>
                                @else
                                    <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[11px] font-semibold text-amber-700">
                                        Bulan Ini
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-2">
                                    <a
                                        href="{{ $waUrl }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="rounded-lg bg-green-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-green-700 transition"
                                    >
                                        Kirim WA
                                    </a>
                                    <form method="POST" action="{{ route('imunisasi.tandai-sudah', $item) }}" class="inline-flex items-center gap-1.5">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="tgl_pelaksanaan" value="{{ now()->toDateString() }}">
                                        <button
                                            type="submit"
                                            class="rounded-lg bg-emerald-50 px-3 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                                        >
                                            Tandai Sudah
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-5 py-10 text-center text-sm text-slate-500">
                                Tidak ada jadwal imunisasi yang jatuh tempo atau terlewat saat ini.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($daftarJadwal->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $daftarJadwal->links() }}
            </div>
        @endif
    </div>
@endsection
