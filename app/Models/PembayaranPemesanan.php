<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'pemesanan_id',
    'metode',
    'nominal',
    'status',
    'bukti_transfer',
    'struk_lunas',
    'dikonfirmasi_oleh',
    'tanggal_dibayar',
    'catatan',
])]
class PembayaranPemesanan extends Model
{
    public function pemesanan(): BelongsTo
    {
        return $this->belongsTo(Pemesanan::class);
    }

    public function petugasKonfirmasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}