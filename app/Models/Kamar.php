<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'kode_kamar',
    'nama_kamar',
    'deskripsi',
    'harga',
    'status',
])]
class Kamar extends Model
{
    public function pemesanans(): HasMany
    {
        return $this->hasMany(Pemesanan::class);
    }

    public function penghunis(): HasMany
    {
        return $this->hasMany(Penghuni::class);
    }
}