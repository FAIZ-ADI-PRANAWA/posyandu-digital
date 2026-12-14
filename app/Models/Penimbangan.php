<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Penimbangan extends Model
{
    use HasFactory;

    protected $table = 'penimbangan';

    protected $fillable = [
        'balita_id',
        'tgl_timbang',
        'umur_bulan',
        'berat_badan',
        'tinggi_badan',
        'lingkar_kepala',
        'status_gizi',
        'catatan_kader',
    ];

    protected function casts(): array
    {
        return [
            'tgl_timbang' => 'date',
            'umur_bulan' => 'integer',
            'berat_badan' => 'decimal:2',
            'tinggi_badan' => 'decimal:1',
            'lingkar_kepala' => 'decimal:1',
        ];
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    /**
     * Klasifikasikan status gizi BB/U berdasarkan standar antropometri Permenkes No. 2/2020.
     */
    public static function klasifikasiStatusGizi(string $jenisKelamin, int $umurBulan, float $beratBadan): string
    {
        $umur = min(60, max(0, $umurBulan));
        $standar = StandarAntropometri::where('jenis_kelamin', $jenisKelamin)
            ->where('umur_bulan', $umur)
            ->first();

        if (! $standar) {
            return 'Berat Badan Normal';
        }

        if ($beratBadan < (float) $standar->sd_min_3) {
            return 'Berat Badan Sangat Kurang';
        }

        if ($beratBadan < (float) $standar->sd_min_2) {
            return 'Berat Badan Kurang';
        }

        if ($beratBadan <= (float) $standar->sd_plus_1) {
            return 'Berat Badan Normal';
        }

        return 'Risiko Berat Badan Lebih';
    }

    /**
     * Kelas CSS badge warna sesuai kategori status gizi.
     */
    public function getStatusGiziBadgeClassAttribute(): string
    {
        return match ($this->status_gizi) {
            'Berat Badan Sangat Kurang' => 'bg-red-100 text-red-800 ring-red-600/20',
            'Berat Badan Kurang' => 'bg-amber-100 text-amber-800 ring-amber-600/20',
            'Berat Badan Normal' => 'bg-emerald-100 text-emerald-800 ring-emerald-600/20',
            'Risiko Berat Badan Lebih' => 'bg-indigo-100 text-indigo-800 ring-indigo-600/20',
            default => 'bg-slate-100 text-slate-700 ring-slate-600/20',
        };
    }
}
