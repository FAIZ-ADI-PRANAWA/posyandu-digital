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
        Schema::create('penimbangan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('balita_id')->constrained('balita')->cascadeOnDelete();
            $table->date('tgl_timbang');
            $table->integer('umur_bulan');
            $table->decimal('berat_badan', 4, 2);
            $table->decimal('tinggi_badan', 4, 1);
            $table->decimal('lingkar_kepala', 4, 1)->nullable();
            $table->string('status_gizi');
            $table->text('catatan_kader')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penimbangan');
    }
};
