<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriCadangan extends Model
{
    use HasFactory;

    private const DEFAULT_OPTIONS = [
        'Cloud Services',
        'Postal / ID Management',
        'Smart Metering',
        'Fleet Card',
        'Fully Homomorphic Encryption Solution',
        'IoT',
        'Secure Communication',
        'FinTech',
        'Secure Storage SSD',
        'Data Certificate',
        'HSM / HSE',
        'Others',
    ];

    protected $table = 'kategori_cadangan';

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
