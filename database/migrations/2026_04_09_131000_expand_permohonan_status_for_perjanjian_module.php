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
        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('status', [
                'Draf',
                'Baru',
                'Sedang Diproses',
                'Menunggu Dokumen Perjanjian',
                'Menunggu Surat Tawaran MKN',
                'Semakan Perjanjian',
                'Ditolak (Pembetulan)',
                'Selesai Perjanjian',
            ])->default('Draf')->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->enum('status', ['Draf', 'Baru', 'Sedang Diproses'])->default('Draf')->change();
        });
    }
};
