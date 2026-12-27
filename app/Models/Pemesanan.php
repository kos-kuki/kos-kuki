<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'nama_lengkap',
    'email',
    'no_hp',
    'alamat',
    'nik',
    'jenis_kelamin',
    'kamar_id',
    'tanggal_masuk',
    'status',
    'status_pembayaran',
    'tanggal_konfirmasi_pembayaran',
    'penghuni_dibuat',
    'catatan',
])]
class Pemesanan extends Model
{
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayaranPemesanans(): HasMany
    {
        return $this->hasMany(PembayaranPemesanan::class);
    }
}