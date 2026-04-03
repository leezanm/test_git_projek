<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriCadangan extends Model
{
    use HasFactory;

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
}
