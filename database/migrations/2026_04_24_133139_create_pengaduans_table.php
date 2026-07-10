<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengaduans', function (Blueprint $table) {
            $table->id();
            $table->string('kode_laporan')->unique();
            $table->string('nama', 100);
            $table->string('no_hp', 15);
            $table->text('url_konten');
            $table->enum('jenis', ['judi_online', 'hoax', 'pornografi', 'ujaran_kebencian', 'penipuan', 'lainnya']);
            $table->text('deskripsi')->nullable();
            $table->string('bukti')->nullable();
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu');
            $table->string('ip_pelapor', 45);
            $table->text('catatan_admin')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduans');
    }
};