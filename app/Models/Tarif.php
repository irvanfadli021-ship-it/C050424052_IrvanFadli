<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Tarif extends Model
{
    protected $fillable = [
        'kota_asal',
        'kota_tujuan',
        'tarif_reguler',
        'tarif_express',
        'estimasi_reguler',
        'estimasi_express',
    ];

    protected $casts = [
        'tarif_reguler' => 'decimal:2',
        'tarif_express' => 'decimal:2',
    ];
}
