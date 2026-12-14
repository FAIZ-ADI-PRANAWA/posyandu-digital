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
        Schema::create('jenis_imunisasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_imunisasi')->unique();
            $table->string('nama_imunisasi');
            $table->integer('usia_wajib_bulan');
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_imunisasi');
    }
};
