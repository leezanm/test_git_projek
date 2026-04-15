<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SerahanDocument extends Model
{
    public const DEFINITIONS = [
        [
            'key' => 'srs_50',
            'name' => 'Spesifikasi Keperluan Sistem (SRS)',
            'template' => '1.TEMPLAT DOKUMEN SPESIFIKASI KEPERLUAN SISTEM (SRS).docx',
            'milestone' => 50,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'sds_50',
            'name' => 'Spesifikasi Rekabentuk Sistem (SDS)',
            'template' => '2.TEMPLAT DOKUMEN SPESIFIKASI REKABENTUK SISTEM (SDS).docx',
            'milestone' => 50,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'pelan_pengujian_sistem_50',
            'name' => 'Pelan Pengujian Sistem',
            'template' => '3.TEMPLAT DOKUMEN PELAN PENGUJIAN SISTEM.docx',
            'milestone' => 50,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'status_pengujian_algoritma_pqc_50',
            'name' => 'Laporan Status Pengujian Algoritma PQC',
            'template' => '4.TEMPLAT LAPORAN STATUS PENGUJIAN ALGORITMA PQC.docx',
            'milestone' => 50,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'status_kemajuan_perjanjian_ip_50',
            'name' => 'Laporan Status Kemajuan Perjanjian Perkongsian IP',
            'template' => '5.TEMPLAT LAPORAN STATUS KEMAJUAN PERJANJIAN PERKONGSIAN IP.docx',
            'milestone' => 50,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'laporan_ujian_sistem_100',
            'name' => 'Dokumen Laporan Ujian Sistem',
            'template' => '6.TEMPLAT DOKUMEN LAPORAN UJIAN SISTEM.docx',
            'milestone' => 100,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'laporan_pengujian_algoritma_pqc_100',
            'name' => 'Laporan Pengujian Algoritma PQC',
            'template' => '7.TEMPLAT LAPORAN PENGUJIAN ALGORITMA PQC.docx',
            'milestone' => 100,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'laporan_perjanjian_perkongsian_ip_100',
            'name' => 'Laporan Perjanjian Perkongsian IP',
            'template' => '8.TEMPLAT LAPORAN PERJANJIAN PERKONGSIAN IP.docx',
            'milestone' => 100,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'dokumentasi_kod_sumber_100',
            'name' => 'Dokumentasi Kod Sumber',
            'template' => '9.TEMPLAT DOKUMENTASI KOD SUMBER.docx',
            'milestone' => 100,
            'required_uploader' => 'participant',
        ],
        [
            'key' => 'laporan_akhir_100',
            'name' => 'Laporan Akhir',
            'template' => '10.TEMPLAT LAPORAN AKHIR.docx',
            'milestone' => 100,
            'required_uploader' => 'participant',
        ],
    ];

    protected $fillable = [
        'permohonan_id',
        'milestone',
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
        'milestone' => 'integer',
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
