<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE permohonan MODIFY skop_projek TEXT NOT NULL');

        DB::table('permohonan')
            ->select('id', 'skop_projek')
            ->orderBy('id')
            ->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    $currentValue = $row->skop_projek;

                    if (!is_string($currentValue) || trim($currentValue) === '') {
                        continue;
                    }

                    $decoded = json_decode($currentValue, true);
                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        continue;
                    }

                    DB::table('permohonan')
                        ->where('id', $row->id)
                        ->update([
                            'skop_projek' => json_encode([$currentValue], JSON_UNESCAPED_UNICODE),
                        ]);
                }
            });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('permohonan')
            ->select('id', 'skop_projek')
            ->orderBy('id')
            ->chunkById(100, function ($rows): void {
                foreach ($rows as $row) {
                    $currentValue = $row->skop_projek;
                    $decoded = is_string($currentValue) ? json_decode($currentValue, true) : null;

                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        DB::table('permohonan')
                            ->where('id', $row->id)
                            ->update([
                                'skop_projek' => (string) ($decoded[0] ?? ''),
                            ]);
                    }
                }
            });

        DB::statement('ALTER TABLE permohonan MODIFY skop_projek VARCHAR(255) NOT NULL');
    }
};