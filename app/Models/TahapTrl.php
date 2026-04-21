<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TahapTrl extends Model
{
    use HasFactory;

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
}
