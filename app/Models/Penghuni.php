<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'nama_lengkap',
    'nik',
    'jenis_kelamin',
    'no_hp',
    'alamat',
    'kamar_id',
    'tanggal_masuk',
    'tanggal_keluar',
    'status',
])]
class Penghuni extends Model
{
    public function kamar(): BelongsTo
    {
        return $this->belongsTo(Kamar::class);
    }

    public function tagihans(): \Illuminate\Database\Eloquent\Relations\HasMany
    {
        return $this->hasMany(Tagihan::class);
    }
}
