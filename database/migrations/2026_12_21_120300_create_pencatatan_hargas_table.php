<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Buat tabel transaksi pencatatan harga harian per pasar & komoditas.
     */
    public function up(): void
    {
        Schema::create('pencatatan_hargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pasar_id')->constrained('pasars')->cascadeOnDelete();
            $table->foreignId('komoditas_id')->constrained('komoditas')->cascadeOnDelete();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->date('tanggal');
            $table->unsignedInteger('harga');
            $table->timestamps();

            // Satu pasar hanya boleh punya satu harga per komoditas di tanggal yang sama
            $table->unique(
                ['pasar_id', 'komoditas_id', 'tanggal'],
                'unique_harga_pasar_komoditas_tanggal'
            );
        });
    }

    /**
     * Hapus tabel pencatatan_hargas.
     */
    public function down(): void
    {
        Schema::dropIfExists('pencatatan_hargas');
    }
};
