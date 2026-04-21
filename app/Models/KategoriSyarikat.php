<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KategoriSyarikat extends Model
{
    use HasFactory;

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
}
