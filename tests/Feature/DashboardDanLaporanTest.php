<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardDanLaporanTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_dashboard_displays_summary_cards_and_monitoring_tables(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();

        $aisyah = Balita::where('nama_balita', 'Aisyah Putri Rahmawati')->firstOrFail();
        $aisyah->penimbangan()->orderByDesc('tgl_timbang')->firstOrFail()->update([
            'berat_badan' => 6.40,
            'status_gizi' => 'Berat Badan Kurang',
        ]);

        $response = $this->actingAs($user)->get(route('dashboard'));

        $response->assertStatus(200);
        $response->assertSee('Total Balita Aktif');
        $response->assertSee('Ditimbang Bulan Ini');
        $response->assertSee('Perlu Pemantauan Gizi');
        $response->assertSee('Daftar Balita Perlu Pemantauan Gizi');
        $response->assertSee('Pengingat Imunisasi Bulan Ini');
        $response->assertSee('Aisyah Putri Rahmawati');
    }

    public function test_cetak_kms_pdf_returns_pdf_response(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $balita = Balita::firstOrFail();

        $response = $this->actingAs($user)->get(route('balita.cetak-kms', $balita));

        $response->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $response->headers->get('content-type'));
    }

    public function test_laporan_bulanan_and_pdf_export_work(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();

        $indexResponse = $this->actingAs($user)->get(route('laporan.index', [
            'bulan' => now()->month,
            'tahun' => now()->year,
        ]));

        $indexResponse->assertStatus(200);
        $indexResponse->assertSee('Total Sasaran Balita (S)');
        $indexResponse->assertSee('Partisipasi (D/S)');
        $indexResponse->assertSee('Cetak Laporan Bulanan (PDF)');

        $pdfResponse = $this->actingAs($user)->get(route('laporan.cetak-pdf', [
            'bulan' => now()->month,
            'tahun' => now()->year,
        ]));

        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }
}
