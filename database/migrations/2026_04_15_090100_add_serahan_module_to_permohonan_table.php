<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->timestamp('serahan_50_submitted_at')->nullable()->after('perjanjian_submitted_at');
            $table->timestamp('serahan_100_submitted_at')->nullable()->after('serahan_50_submitted_at');

            $table->enum('status', [
                'Draf',
                'Dikemukakan',
                'Semakan',
                'Baru',
                'Sedang Diproses',
                'Menunggu Pengesahan',
                'Menunggu Kelulusan',
                'Diluluskan',
                'Ditolak',
                'Menunggu Dokumen Perjanjian',
                'Menunggu Surat Tawaran MKN',
                'Semakan Perjanjian',
                'Ditolak (Pembetulan)',
                'Selesai Perjanjian',
                'Menunggu Dokumen Serahan 50%',
                'Semakan Serahan 50%',
                'Ditolak (Pembetulan Serahan 50%)',
                'Menunggu Dokumen Serahan 100%',
                'Semakan Serahan 100%',
                'Ditolak (Pembetulan Serahan 100%)',
                'Selesai Serahan Dokumen',
            ])->default('Draf')->change();
        });
    }

    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->dropColumn(['serahan_50_submitted_at', 'serahan_100_submitted_at']);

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
};
