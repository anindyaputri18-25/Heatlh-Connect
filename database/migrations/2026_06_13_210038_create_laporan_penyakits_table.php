<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('laporan_penyakits', function (Blueprint $table) {
            $table->id();
            $table->string('nama_penyakit');
            $table->integer('jumlah_kasus');
            $table->string('lokasi_wilayah');
            $table->date('tanggal_lapor');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_penyakits');
    }
};
