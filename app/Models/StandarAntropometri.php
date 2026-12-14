<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StandarAntropometri extends Model
{
    use HasFactory;

    protected $table = 'standar_antropometri';

    protected $fillable = [
        'jenis_kelamin',
        'umur_bulan',
        'sd_min_3',
        'sd_min_2',
        'median',
        'sd_plus_1',
        'sd_plus_2',
    ];

    protected function casts(): array
    {
        return [
            'umur_bulan' => 'integer',
            'sd_min_3' => 'decimal:1',
            'sd_min_2' => 'decimal:1',
            'median' => 'decimal:1',
            'sd_plus_1' => 'decimal:1',
            'sd_plus_2' => 'decimal:1',
        ];
    }
}
