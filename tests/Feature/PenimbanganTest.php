<?php

namespace Tests\Feature;

use App\Models\Balita;
use App\Models\Penimbangan;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PenimbanganTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    public function test_kader_can_view_and_filter_penimbangan_index(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();

        $response = $this->actingAs($user)->get(route('penimbangan.index', ['search' => 'Aisyah']));

        $response->assertStatus(200);
        $response->assertSee('Aisyah Putri Rahmawati');
        $response->assertDontSee('Muhammad Arkan Pratama');
    }

    public function test_store_penimbangan_classifies_status_gizi_and_redirects_to_balita_show(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $balita = Balita::create([
            'nik' => '3273011122334455',
            'nama_balita' => 'Bayi Uji Gizi',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => Carbon::today()->subMonths(6)->toDateString(),
            'nama_ibu' => 'Ibu Uji',
            'no_wa_ortu' => '628123450000',
            'alamat' => 'Jl. Uji No. 1',
            'berat_lahir' => 3.20,
            'panjang_lahir' => 50.0,
            'status_aktif' => true,
        ]);

        // Untuk Laki-laki 6 bulan: sd_min_3 = 5.7, sd_min_2 = 6.4, median = 7.9, sd_plus_1 = 8.8
        $response = $this->actingAs($user)->post(route('penimbangan.store'), [
            'balita_id' => $balita->id,
            'tgl_timbang' => Carbon::today()->toDateString(),
            'berat_badan' => 7.90,
            'tinggi_badan' => 67.5,
            'lingkar_kepala' => 43.0,
            'catatan_kader' => 'Sehat',
        ]);

        $response->assertRedirect(route('balita.show', $balita));

        $penimbangan = Penimbangan::where('balita_id', $balita->id)->firstOrFail();
        $this->assertSame(6, $penimbangan->umur_bulan);
        $this->assertSame('Berat Badan Normal', $penimbangan->status_gizi);

        // Uji semua kategori klasifikasi langsung
        $this->assertSame('Berat Badan Sangat Kurang', Penimbangan::klasifikasiStatusGizi('L', 6, 5.5));
        $this->assertSame('Berat Badan Kurang', Penimbangan::klasifikasiStatusGizi('L', 6, 6.0));
        $this->assertSame('Berat Badan Normal', Penimbangan::klasifikasiStatusGizi('L', 6, 8.8));
        $this->assertSame('Risiko Berat Badan Lebih', Penimbangan::klasifikasiStatusGizi('L', 6, 9.0));
    }

    public function test_duplicate_penimbangan_for_same_umur_bulan_is_prevented_unless_update_checked(): void
    {
        $user = User::where('email', 'kader@posyandu.test')->firstOrFail();
        $balita = Balita::where('nama_balita', 'Muhammad Arkan Pratama')->firstOrFail();
        $latest = $balita->penimbangan()->orderByDesc('tgl_timbang')->firstOrFail();

        // Tanpa centang update_if_exists -> ditolak
        $responseReject = $this->actingAs($user)->post(route('penimbangan.store'), [
            'balita_id' => $balita->id,
            'tgl_timbang' => $latest->tgl_timbang->toDateString(),
            'berat_badan' => 8.50,
            'tinggi_badan' => 69.5,
        ]);
        $responseReject->assertSessionHasErrors('tgl_timbang');

        // Dengan update_if_exists = 1 -> diperbarui
        $responseUpdate = $this->actingAs($user)->post(route('penimbangan.store'), [
            'balita_id' => $balita->id,
            'tgl_timbang' => $latest->tgl_timbang->toDateString(),
            'berat_badan' => 8.55,
            'tinggi_badan' => 69.8,
            'update_if_exists' => '1',
        ]);
        $responseUpdate->assertRedirect(route('balita.show', $balita));

        $latest->refresh();
        $this->assertSame('8.55', (string) $latest->berat_badan);
    }
}
