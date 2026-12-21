<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel master pasar tradisional.
     */
    public function up(): void
    {
        Schema::create('pasars', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pasar')->unique();
            $table->text('alamat');
            $table->string('kecamatan', 100);
            $table->timestamps();
        });
    }

    /**
     * Hapus tabel pasars.
     */
    public function down(): void
    {
        Schema::dropIfExists('pasars');
    }
};
