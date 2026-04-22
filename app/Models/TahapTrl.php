<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapTrl extends Model
{
    use HasFactory;

    private const DEFAULT_OPTIONS = [
        'TRL 1' => 'TRL 1 - Prinsip Asas Diperhatikan',
        'TRL 2' => 'TRL 2 - Konsep Teknologi Diformulasikan',
        'TRL 3' => 'TRL 3 - Bukti Konsep Eksperimen',
        'TRL 4' => 'TRL 4 - Teknologi Disahkan di Makmal',
        'TRL 5' => 'TRL 5 - Teknologi Disahkan dalam Persekitaran Berkaitan',
        'TRL 6' => 'TRL 6 - Demonstrasi Teknologi dalam Persekitaran Berkaitan',
        'TRL 7' => 'TRL 7 - Demonstrasi Prototaip Sistem dalam Persekitaran Operasi',
        'TRL 8' => 'TRL 8 - Sistem Lengkap dan Layak',
        'TRL 9' => 'TRL 9 - Sistem Sebenar Terbukti dalam Persekitaran Operasi',
    ];

    protected $table = 'tahap_trl';

    protected $fillable = [
        'kod',
        'nama',
        'susunan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
        'susunan' => 'integer',
    ];

    public static function activeOptions(): array
    {
        $options = static::query()
            ->where('aktif', true)
            ->orderBy('susunan')
            ->orderBy('kod')
            ->get(['kod', 'nama'])
            ->mapWithKeys(function (self $item): array {
                return [$item->kod => trim($item->kod . ' - ' . $item->nama)];
            })
            ->all();

        return $options !== [] ? $options : self::DEFAULT_OPTIONS;
    }

    public static function labelFor(?string $kod): string
    {
        if (!is_string($kod) || trim($kod) === '') {
            return '';
        }

        $item = static::query()
            ->where('kod', $kod)
            ->first(['kod', 'nama']);

        if ($item) {
            return trim($item->kod . ' - ' . $item->nama);
        }

        return self::DEFAULT_OPTIONS[$kod] ?? $kod;
    }
}
