<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmail
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_PARTICIPANT = 'participant';
    public const ROLE_ADMIN = 'admin';
    public const ROLE_SEKRETARIAT = 'sekretariat';
    public const ROLE_KETUA_PMO = 'ketua_pmo';
    public const ROLE_PENGARAH = 'pengarah';
    public const ROLE_PANEL_PENILAI = 'panel_penilai';

    /**
     * Roles that can be created/managed from admin panel.
     *
     * @return array<int, string>
     */
    public static function manageableRoles(): array
    {
        return [
            self::ROLE_ADMIN,
            self::ROLE_SEKRETARIAT,
            self::ROLE_KETUA_PMO,
            self::ROLE_PENGARAH,
            self::ROLE_PANEL_PENILAI,
        ];
    }

    public function normalizedRole(): string
    {
        return strtolower(trim((string) $this->role));
    }

    public function isAdmin(): bool
    {
        return $this->normalizedRole() === self::ROLE_ADMIN;
    }

    public function isParticipant(): bool
    {
        return $this->normalizedRole() === self::ROLE_PARTICIPANT;
    }

    public function isStaff(): bool
    {
        return !$this->isParticipant();
    }

    public static function roleLabel(string $role): string
    {
        $role = strtolower(trim($role));

        return match ($role) {
            self::ROLE_ADMIN => 'Admin',
            self::ROLE_SEKRETARIAT => 'Sekretariat',
            self::ROLE_KETUA_PMO => 'Ketua PMO',
            self::ROLE_PENGARAH => 'Pengarah',
            self::ROLE_PANEL_PENILAI => 'Panel Penilai',
            self::ROLE_PARTICIPANT => 'Peserta',
            default => ucfirst(str_replace('_', ' ', $role)),
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return self::roleLabel((string) $this->role);
    }

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'no_ssm',
        'pqc_id',
        'company_name',
        'role',
        'theme_preference',
        'locale_preference',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the permohonan for the user.
     */
    public function permohonan(): HasMany
    {
        return $this->hasMany(Permohonan::class);
    }

    /**
     * Generate standardized participant PQC ID from SSM number.
     */
    public static function generatePqcId(string $noSsm): string
    {
        $normalizedSsm = strtoupper(preg_replace('/[^A-Za-z0-9]/', '', $noSsm) ?? '');

        return 'PQC'.$normalizedSsm;
    }
}

