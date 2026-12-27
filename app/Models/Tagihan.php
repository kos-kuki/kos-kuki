<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'penghuni_id',
    'kode_tagihan',
    'bulan',
    'tahun',
    'jumlah_tagihan',
    'tanggal_terbit',
    'tanggal_jatuh_tempo',
    'status',
    'catatan',
])]
class Tagihan extends Model
{
    public function penghuni(): BelongsTo
    {
        return $this->belongsTo(Penghuni::class);
    }

    public function pembayarans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Pembayaran::class);
    }
}
