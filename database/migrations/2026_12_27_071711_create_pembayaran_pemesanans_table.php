<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembayaran_pemesanans', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pemesanan_id')
                ->constrained('pemesanans')
                ->cascadeOnDelete();

            $table->enum('metode', ['tunai', 'non_tunai']);

            $table->decimal('nominal', 12, 2);

            $table->enum('status', [
                'menunggu',
                'terkonfirmasi',
                'ditolak'
            ])->default('menunggu');

            $table->string('bukti_transfer')->nullable();

            $table->string('struk_lunas')->nullable();

            $table->foreignId('dikonfirmasi_oleh')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->dateTime('tanggal_dibayar')->nullable();

            $table->text('catatan')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran_pemesanans');
    }
};