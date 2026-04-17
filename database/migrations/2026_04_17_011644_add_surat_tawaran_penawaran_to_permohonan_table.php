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
            $table->string('surat_tawaran_penawaran_path')->nullable()->after('perjanjian_submitted_at');
            $table->string('surat_tawaran_penawaran_nama')->nullable()->after('surat_tawaran_penawaran_path');
            $table->timestamp('surat_tawaran_penawaran_uploaded_at')->nullable()->after('surat_tawaran_penawaran_nama');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table) {
            $table->dropColumn([
                'surat_tawaran_penawaran_path',
                'surat_tawaran_penawaran_nama',
                'surat_tawaran_penawaran_uploaded_at',
            ]);
        });
    }
};
