<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->timestamp('serahan_50_sekretariat_submitted_at')->nullable()->after('serahan_50_submitted_at');
            $table->timestamp('serahan_100_sekretariat_submitted_at')->nullable()->after('serahan_100_submitted_at');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->dropColumn(['serahan_50_sekretariat_submitted_at', 'serahan_100_sekretariat_submitted_at']);
        });
    }
};
