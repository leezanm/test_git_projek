<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Permohonan extends Model
{
    use HasFactory, SoftDeletes;

    private const SKOP_PROJEK_OPTIONS = [
        'Membangunkan persekitaran sandbox Migrasi PQC Kebangsaan ke dalam persekitaran digital sistem sedia di syarikat yang terpilih.',
        'Menjalankan pengujian keupayaan dan kebolehgunaan PQC Kebangsaan terhadap infrastruktur digital sistem sedia ada oleh syarikat yang dipilih.',
        'Menyediakan Laporan Penilaian Pelaksanaan PoC Sandbox PQC Kebangsaan.',
    ];

    private const TAHAP_TRL_OPTIONS = [
        'TRL 4' => 'TRL 4 - Sistem / teknologi disahkan di makmal',
        'TRL 5' => 'TRL 5 - Sistem / teknologi disahkan dalam simulasi persekitaran sebenar',
        'TRL 6' => 'TRL 6 - Sistem / teknologi digunakan dalam persekitaran sebenar',
        'TRL 7' => 'TRL 7 - Sistem / teknologi beroperasi sepenuhnya dalam persekitaran sebenar',
        'TRL 8' => 'TRL 8 - Sistem / teknologi telah lengkap dan layak digunakan',
        'TRL 9' => 'TRL 9 - Sistem / teknologi telah terbukti dalam persekitaran sebenar',
    ];

    protected $table = 'permohonan';

    protected $fillable = [
        'user_id',
        'nama_syarikat',
        'no_pendaftaran_syarikat',
        'tahun_penubuhan',
        'alamat_syarikat',
        'kategori_syarikat',
        'bidang_perniagaan',
        'ketua_nama',
        'ketua_nokp',
        'ketua_jawatan',
        'ketua_emel',
        'ketua_telefon',
        'ketua_hp',
        'tahun_penglibatan',
        'bulan_penglibatan',
        'pengalaman_teknologi_kuantum',
        'projects_data',
        'tajuk_cadangan',
        'tahap_trl',
        'skop_projek',
        'objektif_projek',
        'hasil_dijangka',
        'kategori_cadangan',
        'perlukan_geran',
        'jumlah_geran',
        'sumber_sokongan',
        'keperluan_khas',
        'status',
        'catatan_penolakan',
        'ulasan_pengarah',
        'dokumen_profil_syarikat',
        'dokumen_ssm',
        'dokumen_cv_pasukan',
        'dokumen_cadangan_penuh',
        'dokumen_garis_masa',
        'dokumen_jadual_perancangan',
        'nama_penandatangan',
        'jawatan_penandatangan',
        'tarikh_pengesahan',
        'tandatangan_digital',
        'perjanjian_submitted_at',
        'serahan_50_submitted_at',
        'serahan_100_submitted_at',
        'serahan_50_sekretariat_submitted_at',
        'serahan_100_sekretariat_submitted_at',
        'surat_tawaran_penawaran_path',
        'surat_tawaran_penawaran_nama',
        'surat_tawaran_penawaran_uploaded_at',
    ];

    protected $casts = [
        'tahun_penubuhan' => 'integer',
        'tahun_penglibatan' => 'integer',
        'bulan_penglibatan' => 'integer',
        'projects_data' => 'array',
        'perlukan_geran' => 'boolean',
        'jumlah_geran' => 'decimal:2',
        'tarikh_pengesahan' => 'date',
        'perjanjian_submitted_at' => 'datetime',
        'serahan_50_submitted_at' => 'datetime',
        'serahan_100_submitted_at' => 'datetime',
        'serahan_50_sekretariat_submitted_at' => 'datetime',
        'serahan_100_sekretariat_submitted_at' => 'datetime',
        'surat_tawaran_penawaran_uploaded_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function scopeOrderByLatestActivity(Builder $query): Builder
    {
        return $query
            ->orderByDesc('updated_at')
            ->orderByDesc('created_at');
    }

    public static function tahapTrlOptions(): array
    {
        return self::TAHAP_TRL_OPTIONS;
    }

    public static function skopProjekOptions(): array
    {
        return self::SKOP_PROJEK_OPTIONS;
    }

    public function getTahapTrlLabelAttribute(): string
    {
        return self::TAHAP_TRL_OPTIONS[$this->tahap_trl] ?? $this->tahap_trl;
    }

    public function getSkopProjekDisplayAttribute(): string
    {
        return implode("\n", $this->skop_projek);
    }

    public function getTempohPenglibatanDisplayAttribute(): ?string
    {
        $tahun = $this->tahun_penglibatan;
        $bulan = $this->bulan_penglibatan;

        if ($tahun === null && $bulan === null) {
            return null;
        }

        $parts = [];

        if ($tahun !== null) {
            $parts[] = $tahun . ' tahun';
        }

        if ($bulan !== null) {
            $parts[] = $bulan . ' bulan';
        }

        return implode(' ', $parts);
    }

    public function getIsInitialApplicationCorrectionAttribute(): bool
    {
        return $this->status === 'Ditolak (Pembetulan)' && is_null($this->perjanjian_submitted_at);
    }

    public function getIsPerjanjianCorrectionAttribute(): bool
    {
        return $this->status === 'Ditolak (Pembetulan)' && !is_null($this->perjanjian_submitted_at);
    }

    public function getIsInitialApplicationReworkAttribute(): bool
    {
        return $this->is_initial_application_correction
            || ($this->status === 'Ditolak' && is_null($this->perjanjian_submitted_at));
    }

    protected function skopProjek(): Attribute
    {
        return Attribute::make(
            get: function ($value): array {
                if (is_array($value)) {
                    return array_values(array_filter($value));
                }

                if (!is_string($value) || trim($value) === '') {
                    return [];
                }

                $decoded = json_decode($value, true);

                if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                    return array_values(array_filter($decoded));
                }

                return [$value];
            },
            set: function ($value): string {
                $items = is_array($value) ? $value : [$value];
                $items = array_values(array_filter($items, fn ($item) => is_string($item) && trim($item) !== ''));

                return json_encode($items, JSON_UNESCAPED_UNICODE);
            },
        );
    }

    public function ahliProjek(): HasMany
    {
        return $this->hasMany(AhliProjek::class);
    }

    public function statusHistories(): HasMany
    {
        return $this->hasMany(StatusHistory::class)->orderBy('created_at', 'desc');
    }

    public function perjanjianDocuments(): HasMany
    {
        return $this->hasMany(PerjanjianDocument::class);
    }

    public function serahanDocuments(): HasMany
    {
        return $this->hasMany(SerahanDocument::class);
    }
}
