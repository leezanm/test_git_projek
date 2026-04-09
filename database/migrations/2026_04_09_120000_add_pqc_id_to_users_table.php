<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('pqc_id')->unique()->nullable()->after('no_ssm');
        });

        DB::table('users')
            ->select(['id', 'no_ssm'])
            ->whereNull('pqc_id')
            ->whereNotNull('no_ssm')
            ->orderBy('id')
            ->chunkById(100, function ($users): void {
                foreach ($users as $user) {
                    $normalized = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', (string) $user->no_ssm) ?? '');

                    if ($normalized === '') {
                        continue;
                    }

                    DB::table('users')
                        ->where('id', $user->id)
                        ->update(['pqc_id' => 'PQC'.$normalized]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['pqc_id']);
            $table->dropColumn('pqc_id');
        });
    }
};
