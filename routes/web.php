<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BalitaController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ImunisasiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PenimbanganController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('balita', BalitaController::class)->parameters(['balita' => 'balita']);
    Route::get('/balita/{balita}/cetak-kms', [BalitaController::class, 'cetakKms'])->name('balita.cetak-kms');

    Route::resource('penimbangan', PenimbanganController::class)
        ->only(['index', 'create', 'store', 'destroy'])
        ->parameters(['penimbangan' => 'penimbangan']);

    Route::get('/imunisasi', [ImunisasiController::class, 'index'])->name('imunisasi.index');
    Route::patch('/imunisasi/{riwayatImunisasi}/tandai-sudah', [ImunisasiController::class, 'tandaiSudah'])
        ->name('imunisasi.tandai-sudah');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak-pdf', [LaporanController::class, 'cetakPdf'])->name('laporan.cetak-pdf');
});
