<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kunjungan_lahans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lahan_id')->constrained('lahans')->onDelete('cascade');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->date('tanggal_kunjungan');
            $table->text('kondisi_lahan');
            $table->text('catatan_lapangan');
            $table->string('foto_dokumentasi', 255)->nullable();
            $table->enum('status_tindak_lanjut', ['aman', 'perlu pemantauan', 'perlu tindakan']);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kunjungan_lahans');
    }
};
