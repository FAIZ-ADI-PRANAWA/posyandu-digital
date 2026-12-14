<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisImunisasi extends Model
{
    use HasFactory;

    protected $table = 'jenis_imunisasi';

    protected $fillable = [
        'kode_imunisasi',
        'nama_imunisasi',
        'usia_wajib_bulan',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'usia_wajib_bulan' => 'integer',
        ];
    }

    public function riwayatImunisasi(): HasMany
    {
        return $this->hasMany(RiwayatImunisasi::class, 'jenis_imunisasi_id');
    }
}
