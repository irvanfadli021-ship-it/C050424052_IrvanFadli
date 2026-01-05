<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cabang extends Model
{
    protected $fillable = [
        'kode_cabang',
        'nama_cabang',
        'alamat',
        'kota',
        'provinsi',
        'telepon',
    ];

    /**
     * Get all kurir for this cabang
     */
    public function kurir(): HasMany
    {
        return $this->hasMany(Kurir::class);
    }

    /**
     * Get all paket for this cabang
     */
    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class);
    }
}
