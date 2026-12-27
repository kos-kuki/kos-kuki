<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kamars', function (Blueprint $table) {
            $table->id();
            $table->string('kode_kamar')->unique();
            $table->string('nama_kamar');
            $table->text('deskripsi')->nullable();
            $table->decimal('harga', 12, 2);
            $table->enum('status', [
                'tersedia',
                'dipesan',
                'terisi',
                'perbaikan'
            ])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kamars');
    }
};