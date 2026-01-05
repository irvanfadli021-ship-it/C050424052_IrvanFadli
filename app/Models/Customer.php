<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'nama_customer',
        'email',
        'telepon',
        'alamat',
        'kota',
        'provinsi',
        'kode_pos',
    ];

    /**
     * Get all paket for this customer
     */
    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class);
    }
}
