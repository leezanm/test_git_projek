<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSyarikat extends Model
{
    use HasFactory;

    private const DEFAULT_OPTIONS = [
        'Bumiputera',
        'GLC',
        'Akademik',
        'Badan Berkanun',
        'Agensi Kerajaan',
        'Lain-lain',
    ];

    protected $table = 'kategori_syarikat';

    protected $fillable = [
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
            ->orderBy('nama')
            ->pluck('nama')
            ->all();

        return $options !== [] ? $options : self::DEFAULT_OPTIONS;
    }
}
