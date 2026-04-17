<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement("ALTER TABLE `permohonan` MODIFY `status` ENUM(
            'Draf','Dikemukakan','Semakan','Baru','Sedang Diproses',
            'Menunggu Pengesahan','Menunggu Kelulusan','Diluluskan','Ditolak',
            'Menunggu Dokumen Perjanjian','Menunggu Surat Tawaran MKN','Menunggu Surat Tawaran',
            'Semakan Perjanjian','Ditolak (Pembetulan)','Selesai Perjanjian',
            'Menunggu Dokumen Serahan 50%','Semakan Serahan 50%','Ditolak (Pembetulan Serahan 50%)',
            'Menunggu Dokumen Serahan 100%','Semakan Serahan 100%','Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen'
        ) NOT NULL DEFAULT 'Draf'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `permohonan` MODIFY `status` ENUM(
            'Draf','Dikemukakan','Semakan','Baru','Sedang Diproses',
            'Menunggu Pengesahan','Menunggu Kelulusan','Diluluskan','Ditolak',
            'Menunggu Dokumen Perjanjian','Menunggu Surat Tawaran MKN',
            'Semakan Perjanjian','Ditolak (Pembetulan)','Selesai Perjanjian',
            'Menunggu Dokumen Serahan 50%','Semakan Serahan 50%','Ditolak (Pembetulan Serahan 50%)',
            'Menunggu Dokumen Serahan 100%','Semakan Serahan 100%','Ditolak (Pembetulan Serahan 100%)',
            'Selesai Serahan Dokumen'
        ) NOT NULL DEFAULT 'Draf'");
    }
};
