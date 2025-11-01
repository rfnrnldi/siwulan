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
        Schema::create('halte_brt', function (Blueprint $table) {
            $table->id();
            $table->string('nama_jalan', 100);
            $table->string('lokasi_pemberhentian_bus', 100);
            $table->text('titik_bus_stop_halte')->nullable();
            $table->string('jenis_prasarana', 50)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('halte_brt');
    }
};
