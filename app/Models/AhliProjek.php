<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AhliProjek extends Model
{
    use HasFactory;

    protected $table = 'ahli_projek';

    protected $fillable = [
        'permohonan_id',
        'nama',
        'nokp',
        'jawatan',
        'emel',
        'hp',
        'cv_path',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }
}
