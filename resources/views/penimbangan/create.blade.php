@extends('layouts.app')

@section('title', 'Input Penimbangan')
@section('page_title', 'Input Penimbangan Bulanan')

@section('content')
    @php
        $balitaMeta = $daftarBalita->mapWithKeys(fn ($b) => [
            $b->id => [
                'tanggal_lahir' => $b->tanggal_lahir->toDateString(),
                'jenis_kelamin' => $b->jenis_kelamin,
                'nama' => $b->nama_balita,
            ],
        ]);
    @endphp

    <div
        class="max-w-4xl bg-white rounded-xl border border-slate-200 shadow-sm p-6"
        x-data="penimbanganForm({
            balitaMap: @js($balitaMeta),
            standar: @js($standarAntropometri),
            initialBalitaId: @js((string) old('balita_id', $selectedBalitaId ?? '')),
            initialTglTimbang: @js(old('tgl_timbang', now()->toDateString())),
            initialBeratBadan: @js((string) old('berat_badan', ''))
        })"
    >
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-800">Formulir Penimbangan Balita</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Usia (bulan) dan status gizi BB/U akan dihitung otomatis berdasarkan Permenkes RI No. 2 Tahun 2020.
            </p>
        </div>

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold mb-1">Periksa kembali data penimbangan:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route('penimbangan.store') }}" class="space-y-6">
            @csrf

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label for="balita_id" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Pilih Balita <span class="text-red-500">*</span>
                    </label>
                    <select
                        id="balita_id"
                        name="balita_id"
                        x-model="balitaId"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2.5 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                        <option value="">-- Pilih Balita (Nama &amp; Tanggal Lahir) --</option>
                        @foreach ($daftarBalita as $b)
                            <option value="{{ $b->id }}">
                                {{ $b->nama_balita }} — Lahir: {{ $b->tanggal_lahir->translatedFormat('d M Y') }} ({{ $b->jenis_kelamin === 'L' ? 'L' : 'P' }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label for="tgl_timbang" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tanggal Penimbangan <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="date"
                        id="tgl_timbang"
                        name="tgl_timbang"
                        x-model="tglTimbang"
                        max="{{ now()->toDateString() }}"
                        required
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="berat_badan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Berat Badan (kg) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.01"
                        min="0.5"
                        max="50"
                        id="berat_badan"
                        name="berat_badan"
                        x-model="beratBadan"
                        required
                        placeholder="Contoh: 8.40"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="tinggi_badan" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Tinggi / Panjang Badan (cm) <span class="text-red-500">*</span>
                    </label>
                    <input
                        type="number"
                        step="0.1"
                        min="20"
                        max="150"
                        id="tinggi_badan"
                        name="tinggi_badan"
                        value="{{ old('tinggi_badan') }}"
                        required
                        placeholder="Contoh: 69.5"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <div>
                    <label for="lingkar_kepala" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Lingkar Kepala (cm) <span class="text-slate-400 text-xs">(Opsional)</span>
                    </label>
                    <input
                        type="number"
                        step="0.1"
                        min="15"
                        max="70"
                        id="lingkar_kepala"
                        name="lingkar_kepala"
                        value="{{ old('lingkar_kepala') }}"
                        placeholder="Contoh: 43.5"
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >
                </div>

                <!-- Live Preview Usia & Status Gizi -->
                <div class="md:col-span-2 rounded-xl border border-slate-200 bg-slate-50 p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <div>
                        <p class="text-xs font-medium text-slate-500 uppercase">Pratinjau Otomatis</p>
                        <p class="text-sm text-slate-700 mt-0.5">
                            Perkiraan Usia: <strong x-text="umurBulan !== null ? umurBulan + ' bulan' : '-'"></strong>
                        </p>
                    </div>
                    <div>
                        <span
                            x-show="statusPreview"
                            x-text="statusPreview ? statusPreview.label : ''"
                            :class="statusPreview ? statusPreview.badgeClass : ''"
                            class="inline-flex items-center rounded-full px-3 py-1 text-xs font-semibold ring-1 ring-inset"
                            style="display: none;"
                        ></span>
                        <span x-show="!statusPreview" class="text-xs text-slate-400">
                            Pilih balita &amp; isi berat badan untuk melihat pratinjau status gizi
                        </span>
                    </div>
                </div>

                <div class="md:col-span-2">
                    <label for="catatan_kader" class="block text-sm font-medium text-slate-700 mb-1.5">
                        Catatan Kader <span class="text-slate-400 text-xs">(Opsional)</span>
                    </label>
                    <textarea
                        id="catatan_kader"
                        name="catatan_kader"
                        rows="3"
                        placeholder="Catatan kondisi anak, nafsu makan, edukasi MPASI, atau pemberian PMT..."
                        class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
                    >{{ old('catatan_kader') }}</textarea>
                </div>

                <div class="md:col-span-2">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                        <input
                            type="checkbox"
                            name="update_if_exists"
                            value="1"
                            @checked(old('update_if_exists'))
                            class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                        >
                        <span>Perbarui data jika penimbangan untuk usia bulan yang sama sudah tercatat</span>
                    </label>
                </div>
            </div>

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a
                    href="{{ route('penimbangan.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
                >
                    Simpan Hasil Penimbangan
                </button>
            </div>
        </form>
    </div>
@endsection

@push('scripts')
<script>
    function penimbanganForm(config) {
        return {
            balitaMap: config.balitaMap,
            standar: config.standar,
            balitaId: config.initialBalitaId,
            tglTimbang: config.initialTglTimbang,
            beratBadan: config.initialBeratBadan,

            get umurBulan() {
                if (!this.balitaId || !this.tglTimbang || !this.balitaMap[this.balitaId]) {
                    return null;
                }
                const lahir = new Date(this.balitaMap[this.balitaId].tanggal_lahir + 'T00:00:00');
                const timbang = new Date(this.tglTimbang + 'T00:00:00');
                if (timbang < lahir) {
                    return null;
                }
                let months = (timbang.getFullYear() - lahir.getFullYear()) * 12 + (timbang.getMonth() - lahir.getMonth());
                if (timbang.getDate() < lahir.getDate()) {
                    months -= 1;
                }
                return Math.min(60, Math.max(0, months));
            },

            get statusPreview() {
                const umur = this.umurBulan;
                const bb = parseFloat(this.beratBadan);
                if (umur === null || isNaN(bb) || bb <= 0) {
                    return null;
                }
                const jk = this.balitaMap[this.balitaId].jenis_kelamin;
                const ref = this.standar?.[jk]?.[umur];
                if (!ref) {
                    return null;
                }
                if (bb < ref.sd_min_3) {
                    return { label: 'Berat Badan Sangat Kurang', badgeClass: 'bg-red-100 text-red-800 ring-red-600/20' };
                }
                if (bb < ref.sd_min_2) {
                    return { label: 'Berat Badan Kurang', badgeClass: 'bg-amber-100 text-amber-800 ring-amber-600/20' };
                }
                if (bb <= ref.sd_plus_1) {
                    return { label: 'Berat Badan Normal', badgeClass: 'bg-emerald-100 text-emerald-800 ring-emerald-600/20' };
                }
                return { label: 'Risiko Berat Badan Lebih', badgeClass: 'bg-indigo-100 text-indigo-800 ring-indigo-600/20' };
            }
        };
    }
</script>
@endpush
