<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penghunis', function (Blueprint $table) {
            $table->id();

            $table->string('nama_lengkap');
            $table->string('nik')->unique();
            $table->enum('jenis_kelamin', [
                'laki-laki',
                'perempuan'
            ]);

            $table->string('no_hp');
            $table->text('alamat');

            $table->foreignId('kamar_id')
                ->constrained('kamars')
                ->restrictOnDelete();

            $table->date('tanggal_masuk');
            $table->date('tanggal_keluar')->nullable();

            $table->enum('status', [
                'aktif',
                'selesai'
            ])->default('aktif');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penghunis');
    }
};
