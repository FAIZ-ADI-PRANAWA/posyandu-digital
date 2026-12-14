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
        Schema::create('standar_antropometri', function (Blueprint $table) {
            $table->id();
            $table->enum('jenis_kelamin', ['L', 'P']);
            $table->integer('umur_bulan');
            $table->decimal('sd_min_3', 4, 1);
            $table->decimal('sd_min_2', 4, 1);
            $table->decimal('median', 4, 1);
            $table->decimal('sd_plus_1', 4, 1);
            $table->decimal('sd_plus_2', 4, 1);
            $table->timestamps();

            $table->unique(['jenis_kelamin', 'umur_bulan']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('standar_antropometri');
    }
};
