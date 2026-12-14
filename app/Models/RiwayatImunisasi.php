<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatImunisasi extends Model
{
    use HasFactory;

    protected $table = 'riwayat_imunisasi';

    protected $fillable = [
        'balita_id',
        'jenis_imunisasi_id',
        'tgl_rencana',
        'tgl_pelaksanaan',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tgl_rencana' => 'date',
            'tgl_pelaksanaan' => 'date',
        ];
    }

    public function balita(): BelongsTo
    {
        return $this->belongsTo(Balita::class, 'balita_id');
    }

    public function jenisImunisasi(): BelongsTo
    {
        return $this->belongsTo(JenisImunisasi::class, 'jenis_imunisasi_id');
    }
}
