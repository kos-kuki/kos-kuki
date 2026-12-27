<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'tagihan_id',
    'metode',
    'nominal',
    'status',
    'bukti_transfer',
    'struk_lunas',
    'dikonfirmasi_oleh',
    'tanggal_dibayar',
    'catatan',
])]
class Pembayaran extends Model
{
    public function tagihan(): BelongsTo
    {
        return $this->belongsTo(Tagihan::class);
    }

    public function petugasKonfirmasi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'dikonfirmasi_oleh');
    }
}