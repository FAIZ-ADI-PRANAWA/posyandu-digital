@extends('layouts.app')

@section('title', 'Data Balita')
@section('page_title', 'Master Data Balita')

@section('content')
    <div class="bg-white rounded-xl border border-slate-200 shadow-sm">
        <!-- Header & Actions -->
        <div class="p-5 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="text-base font-semibold text-slate-800">Daftar Balita Terdaftar</h2>
                <p class="text-xs text-slate-500 mt-0.5">Kelola profil balita, data orang tua, dan pantau KMS digital.</p>
            </div>
            <a
                href="{{ route('balita.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-emerald-600 px-4 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
            >
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" />
                </svg>
                <span>Tambah Balita</span>
            </a>
        </div>

        <!-- Search & Filter -->
        <div class="p-5 border-b border-slate-200 bg-slate-50/60">
            <form method="GET" action="{{ route('balita.index') }}" class="flex flex-col sm:flex-row gap-3">
                <div class="flex-1">
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="Cari berdasarkan Nama Balita atau NIK (16 digit)..."
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 placeholder-slate-400 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>
                <div class="sm:w-48">
                    <select
                        name="jenis_kelamin"
                        class="w-full rounded-lg border border-slate-300 bg-white px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        <option value="">Semua Jenis Kelamin</option>
                        <option value="L" @selected($jenisKelamin === 'L')>Laki-laki</option>
                        <option value="P" @selected($jenisKelamin === 'P')>Perempuan</option>
                    </select>
                </div>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="rounded-lg bg-slate-800 px-4 py-2 text-sm font-medium text-white hover:bg-slate-900 transition"
                    >
                        Cari
                    </button>
                    @if ($search !== '' || $jenisKelamin !== '')
                        <a
                            href="{{ route('balita.index') }}"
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
                        <th class="px-5 py-3.5">NIK</th>
                        <th class="px-5 py-3.5">Nama Balita</th>
                        <th class="px-5 py-3.5">Jenis Kelamin</th>
                        <th class="px-5 py-3.5">Tanggal Lahir &amp; Usia</th>
                        <th class="px-5 py-3.5">Nama Ibu</th>
                        <th class="px-5 py-3.5">No. WA Ortu</th>
                        <th class="px-5 py-3.5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200 bg-white">
                    @forelse ($balita as $item)
                        <tr class="hover:bg-slate-50/70 transition">
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-600 whitespace-nowrap">
                                {{ $item->nik }}
                            </td>
                            <td class="px-5 py-3.5">
                                <div class="font-semibold text-slate-800">{{ $item->nama_balita }}</div>
                                @if (! $item->status_aktif)
                                    <span class="inline-block mt-0.5 rounded bg-slate-100 px-1.5 py-0.5 text-[11px] font-medium text-slate-500">
                                        Nonaktif / Lulus
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                @if ($item->jenis_kelamin === 'L')
                                    <span class="inline-flex items-center rounded-full bg-blue-50 px-2.5 py-0.5 text-xs font-medium text-blue-700 ring-1 ring-inset ring-blue-600/20">
                                        Laki-laki
                                    </span>
                                @else
                                    <span class="inline-flex items-center rounded-full bg-pink-50 px-2.5 py-0.5 text-xs font-medium text-pink-700 ring-1 ring-inset ring-pink-600/20">
                                        Perempuan
                                    </span>
                                @endif
                            </td>
                            <td class="px-5 py-3.5 whitespace-nowrap">
                                <div class="text-slate-800">{{ $item->tanggal_lahir->translatedFormat('d M Y') }}</div>
                                <div class="text-xs text-slate-500">{{ $item->usia_format }}</div>
                            </td>
                            <td class="px-5 py-3.5 text-slate-700 whitespace-nowrap">
                                {{ $item->nama_ibu }}
                            </td>
                            <td class="px-5 py-3.5 font-mono text-xs text-slate-700 whitespace-nowrap">
                                {{ $item->no_wa_ortu }}
                            </td>
                            <td class="px-5 py-3.5 text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-1.5">
                                    <a
                                        href="{{ route('balita.show', $item) }}"
                                        class="rounded-lg bg-emerald-50 px-2.5 py-1.5 text-xs font-semibold text-emerald-700 hover:bg-emerald-100 transition"
                                    >
                                        Lihat KMS &amp; Grafik
                                    </a>
                                    <a
                                        href="{{ route('balita.edit', $item) }}"
                                        class="rounded-lg bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700 hover:bg-amber-100 transition"
                                    >
                                        Edit
                                    </a>
                                    <form
                                        method="POST"
                                        action="{{ route('balita.destroy', $item) }}"
                                        onsubmit="return confirm('Yakin ingin menghapus data balita {{ addslashes($item->nama_balita) }}? Seluruh riwayat penimbangan dan imunisasinya juga akan terhapus.');"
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
                            <td colspan="7" class="px-5 py-10 text-center text-sm text-slate-500">
                                Belum ada data balita yang sesuai dengan pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <!-- Pagination -->
        @if ($balita->hasPages())
            <div class="px-5 py-4 border-t border-slate-200">
                {{ $balita->links() }}
            </div>
        @endif
    </div>
@endsection
