<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penghuni_id')
                ->constrained('penghunis')
                ->restrictOnDelete();

            $table->string('kode_tagihan')->unique();

            $table->string('bulan');
            $table->unsignedSmallInteger('tahun');

            $table->decimal('jumlah_tagihan', 12, 2);

            $table->date('tanggal_terbit');
            $table->date('tanggal_jatuh_tempo');

            $table->enum('status', [
                'belum_dibayar',
                'menunggu_konfirmasi',
                'lunas',
                'ditolak'
            ])->default('belum_dibayar');

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
