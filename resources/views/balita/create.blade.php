@extends('layouts.app')

@section('title', 'Tambah Balita')
@section('page_title', 'Tambah Data Balita Baru')

@section('content')
    <div class="max-w-4xl bg-white rounded-xl border border-slate-200 shadow-sm p-6">
        <div class="mb-6 pb-4 border-b border-slate-200">
            <h2 class="text-base font-semibold text-slate-800">Formulir Pendaftaran Balita</h2>
            <p class="text-xs text-slate-500 mt-0.5">
                Jadwal imunisasi dasar wajib akan otomatis dibuat setelah data balita disimpan.
            </p>
        </div>

        <form method="POST" action="{{ route('balita.store') }}" class="space-y-6">
            @csrf

            @include('balita._form')

            <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                <a
                    href="{{ route('balita.index') }}"
                    class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50 transition"
                >
                    Batal
                </a>
                <button
                    type="submit"
                    class="rounded-lg bg-emerald-600 px-5 py-2 text-sm font-semibold text-white shadow-sm hover:bg-emerald-700 transition"
                >
                    Simpan Data Balita
                </button>
            </div>
        </form>
    </div>
@endsection
