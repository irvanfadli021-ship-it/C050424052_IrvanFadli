<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Paket extends Model
{
    protected $fillable = [
        'nomor_paket',
        'customer_id',
        'kurir_id',
        'cabang_id',
        'berat',
        'panjang',
        'lebar',
        'tinggi',
        'isi_paket',
        'nilai_paket',
        'alamat_tujuan',
        'kota_tujuan',
        'provinsi_tujuan',
        'status',
        'tanggal_pengiriman',
    ];

    protected $casts = [
        'tanggal_pengiriman' => 'datetime',
    ];

    /**
     * Get the customer that owns the paket
     */
    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Get the kurir that owns the paket
     */
    public function kurir(): BelongsTo
    {
        return $this->belongsTo(Kurir::class);
    }

    /**
     * Get the cabang that owns the paket
     */
    public function cabang(): BelongsTo
    {
        return $this->belongsTo(Cabang::class);
    }

    /**
     * Get all tracking for this paket
     */
    public function tracking(): HasMany
    {
        return $this->hasMany(Tracking::class);
    }

    /**
     * Alias for tracking relationship
     */
    public function trackings(): HasMany
    {
        return $this->tracking();
    }
}
