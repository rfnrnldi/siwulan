<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('akap', function (Blueprint $table) {
            // Ubah dari date ke time
            $table->time('waktu_kedatangan')->change();
            $table->time('waktu_keberangkatan')->change();
        });
    }

    public function down(): void
    {
        Schema::table('akap', function (Blueprint $table) {
            $table->date('waktu_kedatangan')->change();
            $table->date('waktu_keberangkatan')->change();
        });
    }
};
