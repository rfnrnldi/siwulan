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
        Schema::create('akdp', function (Blueprint $table) {
            $table->id();
            $table->string('bus_shuttle');
            $table->string('tujuan');
            $table->decimal('tarif');
            $table->text('waktu_kedatangan');
            $table->text('waktu_keberangkatan');
            $table->string('kontak_po');
            $table->string('nama_po');
            $table->string('keterangan');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('akdp');
    }
};
