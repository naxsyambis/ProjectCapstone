<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\HasMany;
use NotificationChannels\WebPush\HasPushSubscriptions;
use App\Notifications\ResetPasswordNotification;

class User extends Authenticatable
{
    use HasApiTokens, Notifiable, HasPushSubscriptions;

    protected $table = 'users';

    protected $primaryKey = 'id_user';

    protected $appends = ['foto_url'];

    const CREATED_AT = 'tanggal_daftar';

    protected $fillable = [
        'nama_lengkap',
        'nama_panggilan',
        'email',
        'email_verified_at',
        'password',
        'nomor_hp',
        'usia_orang_tua',
        'foto_profil',
        'role',
        'pengaturan_notifikasi',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'pengaturan_notifikasi' => 'array',
        ];
    }

    public const DEFAULT_NOTIF = [
        'channels' => ['email' => true, 'app' => true, 'push' => false],
        'topics' => [
            'misi' => true,
            'belajar' => true,
            'screening' => true,
            'laporan' => true,
            'pengumuman' => false,
        ],
    ];

    public function notifPrefs(): array
    {
        $saved = $this->pengaturan_notifikasi ?? [];

        return [
            'channels' => array_merge(self::DEFAULT_NOTIF['channels'], $saved['channels'] ?? []),
            'topics' => array_merge(self::DEFAULT_NOTIF['topics'], $saved['topics'] ?? []),
        ];
    }
        public function sendPasswordResetNotification($token): void
    {
        $this->notify(new ResetPasswordNotification($token));
    }

    public function anak(): HasMany
    {
        return $this->hasMany(Anak::class, 'id_user', 'id_user');
    }

    public function assessments(): HasMany
    {
        return $this->hasMany(AssessmentPolaAsuh::class, 'id_user', 'id_user');
    }

    public function rekomendasiMateri(): HasMany
    {
        return $this->hasMany(RekomendasiMateri::class, 'id_user', 'id_user');
    }

    public function progressMateri(): HasMany
    {
        return $this->hasMany(ProgressMateri::class, 'id_user', 'id_user');
    }

    public function hasilQuiz(): HasMany
    {
        return $this->hasMany(HasilQuiz::class, 'id_user', 'id_user');
    }

    public function getFotoUrlAttribute(): ?string
    {
        if (!$this->foto_profil) {
            return null;
        }

        return asset('storage/' . $this->foto_profil);
    }
}