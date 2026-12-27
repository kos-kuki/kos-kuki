<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->string('nik', 20)->nullable()->after('alamat');

            $table->enum('jenis_kelamin', [
                'laki-laki',
                'perempuan'
            ])->nullable()->after('nik');

            $table->enum('status_pembayaran', [
                'belum_dibayar',
                'menunggu_konfirmasi',
                'lunas',
                'ditolak'
            ])->default('belum_dibayar')->after('status');

            $table->dateTime('tanggal_konfirmasi_pembayaran')
                ->nullable()
                ->after('status_pembayaran');

            $table->boolean('penghuni_dibuat')
                ->default(false)
                ->after('tanggal_konfirmasi_pembayaran');
        });
    }

    public function down(): void
    {
        Schema::table('pemesanans', function (Blueprint $table) {
            $table->dropColumn([
                'nik',
                'jenis_kelamin',
                'status_pembayaran',
                'tanggal_konfirmasi_pembayaran',
                'penghuni_dibuat',
            ]);
        });
    }
};