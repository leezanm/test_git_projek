<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PerjanjianDocument extends Model
{
    public const DEFINITIONS = [
        [
            'key' => 'surat_perakuan_terima',
            'name' => 'Surat Perakuan Terima',
            'template' => 'Templat POC PQC Sandbox Disclosure Form.docx',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_aku_janji',
            'name' => 'Surat Aku Janji',
            'template' => 'Templat Surat Akujanji Penyertaan POC PQC Sandbox.docx',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_aku_janji_geran',
            'name' => 'Surat Aku Janji (Geran Kebangsaan)',
            'template' => 'Templat Surat Akujanji Penyertaan & Geran Kebangsaan .docx',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_perwakilan_kuasa',
            'name' => 'Surat Perwakilan Kuasa',
            'template' => 'Surat Perwakilan Kuasa.pdf',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_setuju_ip',
            'name' => 'Surat Setuju IP',
            'template' => 'Templat Surat Setuju Perjanjian Pemilikan Bersama IP.docx',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'nda',
            'name' => 'NDA (Perakuan Akta Rahsia Rasmi)',
            'template' => 'Perakuan Di Bawah Akta Rahsia Rasmi_NDA.pdf',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_setuju_loi',
            'name' => 'Surat Setuju Penyertaan (LOI)',
            'template' => 'Templat Surat Setuju Penyertaan (LOI) POC PQC Sandbox.docx',
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'surat_tawaran_mkn',
            'name' => 'Surat Tawaran',
            'template' => null,
            'required_uploader' => 'secretariat',
        ],
    ];

    protected $fillable = [
        'permohonan_id',
        'document_key',
        'document_name',
        'template_filename',
        'required_uploader',
        'uploaded_file_path',
        'uploaded_original_name',
        'uploaded_mime',
        'uploaded_size',
        'uploaded_at',
        'uploaded_by',
        'verification_status',
        'verification_note',
        'verified_at',
        'verified_by',
    ];

    protected $casts = [
        'uploaded_at' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function permohonan(): BelongsTo
    {
        return $this->belongsTo(Permohonan::class);
    }

    public function uploader(): BelongsTo
    {
        return $this->belongsTo(User::class, 'uploaded_by');
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function hasUpload(): bool
    {
        return !empty($this->uploaded_file_path);
    }

    public static function definitionByKey(string $key): ?array
    {
        foreach (self::DEFINITIONS as $definition) {
            if ($definition['key'] === $key) {
                return $definition;
            }
        }

        return null;
    }
}
