<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kurir extends Model
{
    protected $fillable = [
        'nama_kurir',
        'nomoridentitas',
        'telepon',
        'cabang_id',
    ];

    /**
     * Get the cabang that owns the kurir
     */
    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    /**
     * Get all paket for this kurir
     */
    public function paket(): HasMany
    {
        return $this->hasMany(Paket::class);
    }
}
