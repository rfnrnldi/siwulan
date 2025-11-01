<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('jadwal_brt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('halte_id')->constrained('halte_brt')->onDelete('cascade');
            $table->integer('nomor_bus');
            $table->integer('nomor_rute');
            $table->time('waktu')->nullable();
            $table->timestamps();

            // Mencegah duplikasi jadwal
            $table->unique(['halte_id', 'nomor_bus', 'nomor_rute']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_brt');
    }
};
