<?php

namespace Database\Seeders;

use App\Models\Kamar;
use Illuminate\Database\Seeder;

class KamarSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 27; $i++) {
            Kamar::updateOrCreate(
                ['kode_kamar' => 'K' . str_pad($i, 2, '0', STR_PAD_LEFT)],
                [
                    'nama_kamar' => 'Kamar ' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'deskripsi' => 'Informasi kamar Kos Kuki.',
                    'harga' => 500000,
                    'status' => 'tersedia',
                ]
            );
        }
    }
}