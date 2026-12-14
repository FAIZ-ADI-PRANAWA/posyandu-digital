<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\JenisImunisasi;
use App\Models\RiwayatImunisasi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BalitaManagementTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_kader_can_view_and_search_balita_list(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();

        $response = $this->actingAs($user)->get(route('balita.index', ['search' => 'Arkan']));

        $response->assertStatus(200);
        $response->assertSee('Muhammad Arkan Pratama');
        $response->assertDontSee('Aisyah Putri Rahmawati');
    }

    public function test_store_balita_normalizes_wa_and_creates_immunization_schedules(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $tanggalLahir = Carbon::today()->subMonths(2)->toDateString();

        $response = $this->actingAs($user)->post(route('balita.store'), [
            'nik' => '3273019999888877',
            'nama_balita' => 'Bima Sakti',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => $tanggalLahir,
            'nama_ibu' => 'Ibu Bima',
            'nama_ayah' => 'Ayah Bima',
            'no_wa_ortu' => '081299988877',
            'alamat' => 'Jl. Mawar No. 5',
            'berat_lahir' => '3.10',
            'panjang_lahir' => '49.0',
        ]);

        $response->assertRedirect(route('balita.index'));

        $balita = Balita::where('nik', '3273019999888877')->firstOrFail();
        $this->assertSame('6281299988877', $balita->no_wa_ortu);

        $expectedCount = JenisImunisasi::count();
        $schedules = RiwayatImunisasi::where('balita_id', $balita->id)->get();
        $this->assertCount($expectedCount, $schedules);

        foreach ($schedules as $schedule) {
            $this->assertSame('dijadwalkan', $schedule->status);
            $expectedDate = Carbon::parse($tanggalLahir)
                ->addMonths($schedule->jenisImunisasi->usia_wajib_bulan)
                ->toDateString();
            $this->assertSame($expectedDate, $schedule->tgl_rencana->toDateString());
        }
    }

    public function test_store_balita_validates_16_digit_unique_nik(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $existing = Balita::firstOrFail();

        $response = $this->actingAs($user)->post(route('balita.store'), [
            'nik' => $existing->nik,
            'nama_balita' => 'Duplikat NIK',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => Carbon::today()->subMonths(1)->toDateString(),
            'nama_ibu' => 'Ibu Test',
            'no_wa_ortu' => '08123456789',
            'alamat' => 'Jl. Test',
            'berat_lahir' => '3.00',
            'panjang_lahir' => '48.0',
        ]);

        $response->assertSessionHasErrors('nik');
    }
}
