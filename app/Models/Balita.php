<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Balita extends Model
{
    use HasFactory;

    protected $table = 'balita';

    protected $fillable = [
        'nik',
        'nama_balita',
        'jenis_kelamin',
        'tanggal_lahir',
        'nama_ibu',
        'nama_ayah',
        'no_wa_ortu',
        'alamat',
        'berat_lahir',
        'panjang_lahir',
        'status_aktif',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_lahir' => 'date',
            'berat_lahir' => 'decimal:2',
            'panjang_lahir' => 'decimal:1',
            'status_aktif' => 'boolean',
        ];
    }

    public function penimbangan(): HasMany
    {
        return $this->hasMany(Penimbangan::class, 'balita_id');
    }

    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'balita_id');
    }

    /**
     * Format usia saat ini dalam bentuk "X Tahun Y Bulan".
     */
    public function getUsiaFormatAttribute(): string
    {
        $totalBulan = (int) $this->tanggal_lahir->diffInMonths(now());
        $tahun = intdiv($totalBulan, 12);
        $bulan = $totalBulan % 12;

        return "{$tahun} Tahun {$bulan} Bulan";
    }
}
