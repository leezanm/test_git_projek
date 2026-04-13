<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        // Expand permohonan status enum with workflow states
        DB::statement("ALTER TABLE permohonan MODIFY COLUMN status ENUM(
            'Draf',
            'Baru',
            'Sedang Diproses',
            'Menunggu Pengesahan',
            'Menunggu Kelulusan',
            'Diluluskan',
            'Ditolak',
            'Ditolak (Pembetulan)',
            'Menunggu Dokumen Perjanjian',
            'Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian',
            'Selesai Perjanjian'
        ) NOT NULL DEFAULT 'Draf'");

        // Add ulasan_pengarah column to permohonan
        Schema::table('permohonan', function (Blueprint $table) {
            $table->text('ulasan_pengarah')->nullable()->after('catatan_penolakan');
        });

        // Add notes column to status_histories
        Schema::table('status_histories', function (Blueprint $table) {
            $table->text('notes')->nullable()->after('changed_by');
        });
    }

    public function down(): void
    {
        Schema::table('status_histories', function (Blueprint $table) {
            $table->dropColumn('notes');
        });

        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn('ulasan_pengarah');
        });

        DB::statement("ALTER TABLE permohonan MODIFY COLUMN status ENUM(
            'Draf',
            'Baru',
            'Sedang Diproses',
            'Menunggu Dokumen Perjanjian',
            'Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian',
            'Ditolak (Pembetulan)',
            'Selesai Perjanjian'
        ) NOT NULL DEFAULT 'Draf'");
    }
};
