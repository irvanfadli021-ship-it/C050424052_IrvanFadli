<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tracking extends Model
{
    protected $fillable = [
        'paket_id',
        'status',
        'keterangan',
        'lokasi',
        'waktu_update',
    ];

    protected $casts = [
        'waktu_update' => 'datetime',
    ];

    /**
     * Get the paket that owns the tracking
     */
    public function paket(): BelongsTo
    {
        return $this->belongsTo(Paket::class);
    }
}
