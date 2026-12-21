<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel master komoditas pangan.
     */
    public function up(): void
    {
        Schema::create('komoditas', function (Blueprint $table) {
            $table->id();
            $table->string('nama_komoditas')->unique();
            $table->string('satuan', 30);
            $table->string('kategori', 60);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel komoditas.
     */
    public function down(): void
    {
        Schema::dropIfExists('komoditas');
    }
};
