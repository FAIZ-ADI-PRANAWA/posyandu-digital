<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\RiwayatImunisasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KmsDanImunisasiTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_balita_show_renders_kms_chart_data_and_wa_link(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $balita = Balita::where('nama_balita', 'Muhammad Arkan Pratama')->firstOrFail();

        $response = $this->actingAs($user)->get(route('balita.show', $balita));

        $response->assertStatus(200);
        $response->assertSee('Grafik Pertumbuhan KMS (BB/U)');
        $response->assertSee('0–24 Bulan');
        $response->assertSee('0–60 Bulan');
        $response->assertSee('https://wa.me/6281234567801');
        $response->assertSee('Tandai Sudah Imunisasi');
    }

    public function test_imunisasi_index_shows_due_or_overdue_schedules_and_can_mark_done(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();

        $jadwal = RiwayatImunisasi::where('status', 'dijadwalkan')->firstOrFail();
        $jadwal->update(['tgl_rencana' => Carbon::today()->toDateString()]);

        $response = $this->actingAs($user)->get(route('imunisasi.index'));
        $response->assertStatus(200);
        $response->assertSee($jadwal->balita->nama_balita);

        $tglPelaksanaan = Carbon::today()->toDateString();
        $patchResponse = $this->actingAs($user)
            ->from(route('imunisasi.index'))
            ->patch(route('imunisasi.tandai-sudah', $jadwal), [
                'tgl_pelaksanaan' => $tglPelaksanaan,
            ]);

        $patchResponse->assertRedirect(route('imunisasi.index'));

        $jadwal->refresh();
        $this->assertSame('sudah', $jadwal->status);
        $this->assertSame($tglPelaksanaan, $jadwal->tgl_pelaksanaan->toDateString());
    }
}
