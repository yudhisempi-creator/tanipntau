<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('petanis', function (Blueprint $table) {
            $table->id();
            $table->string('nama_petani', 100);
            $table->string('nik_dummy', 16);
            $table->text('alamat');
            $table->string('desa', 100);
            $table->string('kecamatan', 100);
            $table->string('nomor_hp_dummy', 20);
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('petanis');
    }
};
