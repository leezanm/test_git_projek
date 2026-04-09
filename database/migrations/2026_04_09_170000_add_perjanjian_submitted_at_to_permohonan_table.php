<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->timestamp('perjanjian_submitted_at')->nullable()->after('status');
        });
    }

    public function down(): void
    {
        Schema::table('permohonan', function (Blueprint $table): void {
            $table->dropColumn('perjanjian_submitted_at');
        });
    }
};
