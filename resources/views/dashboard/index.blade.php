@extends('layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard Posyandu')

@section('content')
    <div class="space-y-6">
        <!-- 4 Kartu Ringkasan -->
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Total Balita Aktif</p>
                <p class="text-3xl font-bold text-slate-800 mt-2">{{ $totalBalitaAktif }}</p>
                <p class="text-xs text-slate-500 mt-1">Sasaran balita terdaftar</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Ditimbang Bulan Ini</p>
                <p class="text-3xl font-bold text-emerald-600 mt-2">{{ $balitaDitimbangBulanIni }}</p>
                <p class="text-xs text-slate-500 mt-1">Dari {{ $totalBalitaAktif }} balita aktif</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Perlu Pemantauan Gizi</p>
                <p class="text-3xl font-bold text-amber-600 mt-2">{{ $balitaPerluPemantauan->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">BB Kurang / Sangat Kurang</p>
            </div>

            <div class="bg-white rounded-xl border border-slate-200 p-5 shadow-sm">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">Jadwal Imunisasi</p>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $pengingatImunisasi->count() }}</p>
                <p class="text-xs text-slate-500 mt-1">Jatuh tempo bulan ini / terlewat</p>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-2 gap-6">
            <!-- Tabel 1: Daftar Balita Perlu Pemantauan Gizi -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">Daftar Balita Perlu Pemantauan Gizi</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Balita dengan status gizi terakhir Kurang atau Sangat Kurang.</p>
                    </div>
                    <a href="{{ route('penimbangan.create') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                        + Timbang
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Nama Balita</th>
                                <th class="px-4 py-3">BB Terakhir</th>
                                <th class="px-4 py-3">Status Gizi</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($balitaPerluPemantauan as $b)
                                @php
                                    $terakhir = $b->penimbangan->first();
                                    $pesanGizi = "Halo Ibu {$b->nama_ibu}, hasil pemantauan Posyandu menunjukkan berat badan *{$b->nama_balita}* ({$terakhir->berat_badan} kg) berada pada kategori *{$terakhir->status_gizi}*. Mohon rutin hadir ke Posyandu untuk pemantauan dan PMT.";
                                    $waGiziUrl = "https://wa.me/{$b->no_wa_ortu}?text=" . rawurlencode($pesanGizi);
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('balita.show', $b) }}" class="font-semibold text-emerald-700 hover:underline">
                                            {{ $b->nama_balita }}
                                        </a>
                                        <div class="text-xs text-slate-400">{{ $b->usia_format }}</div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap font-medium text-slate-800">
                                        {{ number_format((float) $terakhir->berat_badan, 2) }} kg
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex items-center rounded-full px-2.5 py-0.5 text-xs font-semibold ring-1 ring-inset {{ $terakhir->status_gizi_badge_class }}">
                                            {{ $terakhir->status_gizi }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a
                                                href="{{ $waGiziUrl }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="rounded-lg bg-green-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-green-700 transition"
                                            >
                                                WA Ortu
                                            </a>
                                            <a
                                                href="{{ route('balita.show', $b) }}"
                                                class="rounded-lg bg-slate-100 px-2.5 py-1 text-xs font-semibold text-slate-700 hover:bg-slate-200 transition"
                                            >
                                                KMS
                                            </a>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-400">
                                        Seluruh balita aktif berada pada status gizi normal.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Tabel 2: Pengingat Imunisasi Bulan Ini -->
            <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
                <div class="p-5 border-b border-slate-200 flex items-center justify-between">
                    <div>
                        <h2 class="text-base font-semibold text-slate-800">Pengingat Imunisasi Bulan Ini</h2>
                        <p class="text-xs text-slate-500 mt-0.5">Jadwal imunisasi yang jatuh tempo bulan ini atau terlewat.</p>
                    </div>
                    <a href="{{ route('imunisasi.index') }}" class="text-xs font-semibold text-emerald-700 hover:underline">
                        Lihat Semua
                    </a>
                </div>
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-200 text-sm">
                        <thead class="bg-slate-50 text-left text-xs font-semibold uppercase text-slate-500">
                            <tr>
                                <th class="px-4 py-3">Balita</th>
                                <th class="px-4 py-3">Imunisasi</th>
                                <th class="px-4 py-3">Jadwal</th>
                                <th class="px-4 py-3 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-200">
                            @forelse ($pengingatImunisasi as $imun)
                                @php
                                    $terlewat = $imun->tgl_rencana->lt($today);
                                    $pesanWa = "Halo Ibu {$imun->balita->nama_ibu}, kami dari Posyandu Digital mengingatkan dengan ramah bahwa *{$imun->balita->nama_balita}* memiliki jadwal imunisasi *{$imun->jenisImunisasi->nama_imunisasi}* pada tanggal *{$imun->tgl_rencana->translatedFormat('d F Y')}*. Mohon kehadirannya di Posyandu. Terima kasih.";
                                    $waImunUrl = "https://wa.me/{$imun->balita->no_wa_ortu}?text=" . rawurlencode($pesanWa);
                                @endphp
                                <tr class="hover:bg-slate-50/70">
                                    <td class="px-4 py-3">
                                        <a href="{{ route('balita.show', $imun->balita) }}" class="font-semibold text-emerald-700 hover:underline">
                                            {{ $imun->balita->nama_balita }}
                                        </a>
                                        <div class="text-xs text-slate-400">Ibu {{ $imun->balita->nama_ibu }}</div>
                                    </td>
                                    <td class="px-4 py-3 text-slate-700 font-medium">
                                        {{ $imun->jenisImunisasi->nama_imunisasi }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="text-slate-700">{{ $imun->tgl_rencana->translatedFormat('d M Y') }}</div>
                                        @if ($terlewat)
                                            <span class="inline-flex rounded-full bg-red-100 px-2 py-0.5 text-[10px] font-semibold text-red-700">Terlewat</span>
                                        @else
                                            <span class="inline-flex rounded-full bg-amber-100 px-2 py-0.5 text-[10px] font-semibold text-amber-700">Bulan Ini</span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <div class="inline-flex items-center gap-1.5">
                                            <a
                                                href="{{ $waImunUrl }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="rounded-lg bg-green-600 px-2.5 py-1 text-xs font-semibold text-white hover:bg-green-700 transition"
                                            >
                                                Kirim WA
                                            </a>
                                            <form method="POST" action="{{ route('imunisasi.tandai-sudah', $imun) }}" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="tgl_pelaksanaan" value="{{ now()->toDateString() }}">
                                                <button
                                                    type="submit"
                                                    class="rounded-lg bg-emerald-50 px-2.5 py-1 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                                                >
                                                    Sudah
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="px-4 py-8 text-center text-slate-400">
                                        Tidak ada jadwal imunisasi yang jatuh tempo bulan ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
