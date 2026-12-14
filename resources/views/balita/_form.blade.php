@if ($errors->any())
    <div class="mb-6 rounded-lg bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
        <p class="font-semibold mb-1">Periksa kembali data yang Anda masukkan:</p>
        <ul class="list-disc list-inside space-y-0.5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="grid grid-cols-1 md:grid-cols-2 gap-5">
    <div>
        <label for="nik" class="block text-sm font-medium text-slate-700 mb-1.5">
            NIK Balita (16 Digit) <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="nik"
            name="nik"
            maxlength="16"
            value="{{ old('nik', $balita->nik ?? '') }}"
            required
            placeholder="Contoh: 3273011205250001"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="nama_balita" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nama Lengkap Balita <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="nama_balita"
            name="nama_balita"
            value="{{ old('nama_balita', $balita->nama_balita ?? '') }}"
            required
            placeholder="Masukkan nama lengkap anak"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="jenis_kelamin" class="block text-sm font-medium text-slate-700 mb-1.5">
            Jenis Kelamin <span class="text-red-500">*</span>
        </label>
        <select
            id="jenis_kelamin"
            name="jenis_kelamin"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
            <option value="">-- Pilih Jenis Kelamin --</option>
            <option value="L" @selected(old('jenis_kelamin', $balita->jenis_kelamin ?? '') === 'L')>Laki-laki (L)</option>
            <option value="P" @selected(old('jenis_kelamin', $balita->jenis_kelamin ?? '') === 'P')>Perempuan (P)</option>
        </select>
    </div>

    <div>
        <label for="tanggal_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
            Tanggal Lahir <span class="text-red-500">*</span>
        </label>
        <input
            type="date"
            id="tanggal_lahir"
            name="tanggal_lahir"
            max="{{ now()->toDateString() }}"
            value="{{ old('tanggal_lahir', isset($balita) ? $balita->tanggal_lahir->toDateString() : '') }}"
            required
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="nama_ibu" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nama Ibu <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="nama_ibu"
            name="nama_ibu"
            value="{{ old('nama_ibu', $balita->nama_ibu ?? '') }}"
            required
            placeholder="Nama ibu kandung"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="nama_ayah" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nama Ayah (Opsional)
        </label>
        <input
            type="text"
            id="nama_ayah"
            name="nama_ayah"
            value="{{ old('nama_ayah', $balita->nama_ayah ?? '') }}"
            placeholder="Nama ayah"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
    </div>

    <div>
        <label for="no_wa_ortu" class="block text-sm font-medium text-slate-700 mb-1.5">
            Nomor WhatsApp Orang Tua <span class="text-red-500">*</span>
        </label>
        <input
            type="text"
            id="no_wa_ortu"
            name="no_wa_ortu"
            value="{{ old('no_wa_ortu', $balita->no_wa_ortu ?? '') }}"
            required
            placeholder="Contoh: 081234567890"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >
        <p class="mt-1 text-xs text-slate-400">Awalan 08... akan otomatis disimpan menjadi 628...</p>
    </div>

    <div class="grid grid-cols-2 gap-3">
        <div>
            <label for="berat_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
                Berat Lahir (kg) <span class="text-red-500">*</span>
            </label>
            <input
                type="number"
                step="0.01"
                min="0.5"
                max="9.99"
                id="berat_lahir"
                name="berat_lahir"
                value="{{ old('berat_lahir', $balita->berat_lahir ?? '') }}"
                required
                placeholder="3.20"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
            >
        </div>
        <div>
            <label for="panjang_lahir" class="block text-sm font-medium text-slate-700 mb-1.5">
                Panjang Lahir (cm) <span class="text-red-500">*</span>
            </label>
            <input
                type="number"
                step="0.1"
                min="20"
                max="99.9"
                id="panjang_lahir"
                name="panjang_lahir"
                value="{{ old('panjang_lahir', $balita->panjang_lahir ?? '') }}"
                required
                placeholder="49.5"
                class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
            >
        </div>
    </div>

    <div class="md:col-span-2">
        <label for="alamat" class="block text-sm font-medium text-slate-700 mb-1.5">
            Alamat Lengkap <span class="text-red-500">*</span>
        </label>
        <textarea
            id="alamat"
            name="alamat"
            rows="3"
            required
            placeholder="Masukkan alamat tempat tinggal (RT/RW, Dusun/Jalan)"
            class="w-full rounded-lg border border-slate-300 px-3.5 py-2 text-sm text-slate-800 focus:border-emerald-500 focus:outline-none focus:ring-2 focus:ring-emerald-500/20"
        >{{ old('alamat', $balita->alamat ?? '') }}</textarea>
    </div>

    @isset($balita)
        <div class="md:col-span-2">
            <label class="inline-flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                <input
                    type="checkbox"
                    name="status_aktif"
                    value="1"
                    @checked(old('status_aktif', $balita->status_aktif))
                    class="rounded border-slate-300 text-emerald-600 focus:ring-emerald-500"
                >
                <span>Status Balita Aktif (centang jika masih dalam pemantauan Posyandu)</span>
            </label>
        </div>
    @endisset
</div>
