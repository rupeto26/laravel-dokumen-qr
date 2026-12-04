<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumen', function (Blueprint $table) {
            $table->id();
            $table->foreignId('penerbit_id')->constrained('users');

            // Penomoran: urut per jenis per tahun, dijaga oleh unique index.
            $table->string('jenis', 2);
            $table->unsignedSmallInteger('tahun');
            $table->unsignedInteger('urut');
            $table->string('nomor')->unique();

            $table->string('perihal');
            $table->text('isi');
            $table->date('tanggal');
            $table->string('penandatangan_nama');
            $table->string('penandatangan_jabatan');

            // Kode acak di QR, sidik isi dokumen, dan sidik file PDF yang diterbitkan.
            $table->string('kode_verifikasi', 40)->unique();
            $table->char('sidik_data', 64);
            $table->char('sidik_file', 64)->index();
            $table->string('path_file');

            $table->timestamp('dicabut_pada')->nullable();
            $table->string('alasan_pencabutan')->nullable();
            $table->timestamps();

            $table->unique(['jenis', 'tahun', 'urut']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumen');
    }
};
