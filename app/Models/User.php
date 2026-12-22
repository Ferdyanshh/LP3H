<?php

namespace App\Models;

use App\Casts\SafeEncryptedString;
use Illuminate\Auth\MustVerifyEmail as MustVerifyEmailTrait;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable implements MustVerifyEmailContract
{
    use HasFactory, MustVerifyEmailTrait, Notifiable;

    public const ROLE_SUPER_ADMIN = 'super_admin';

    public const ROLE_ADMIN_PELATIHAN = 'admin_pelatihan';

    public const ROLE_ADMIN_KEUANGAN = 'admin_keuangan';

    public const ROLE_PESERTA = 'peserta';

    /** @var array<string, string> */
    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Admin',
        self::ROLE_ADMIN_PELATIHAN => 'Admin Pelatihan',
        self::ROLE_ADMIN_KEUANGAN => 'Admin Keuangan',
        self::ROLE_PESERTA => 'Peserta',
    ];

    protected $fillable = [
        'name',
        'email',
        'password',
        'alamat',
        'no_telp',
        'pendidikan_terakhir',
        'pekerjaan',
        'ktp_path',
        'profile_photo_path',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'last_login_at' => 'datetime',
            'password' => 'hashed',
            'alamat' => SafeEncryptedString::class,
        ];
    }

    public function isAdmin(): bool
    {
        return $this->hasAnyRole(self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN_PELATIHAN, self::ROLE_ADMIN_KEUANGAN, 'admin');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function canManageTraining(): bool
    {
        return $this->hasAnyRole(self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN_PELATIHAN, 'admin');
    }

    public function canManageFinance(): bool
    {
        return $this->hasAnyRole(self::ROLE_SUPER_ADMIN, self::ROLE_ADMIN_KEUANGAN, 'admin');
    }

    public function hasAnyRole(string ...$roles): bool
    {
        return in_array($this->role, $roles, true);
    }

    public function roleLabel(): string
    {
        return self::ROLES[$this->role] ?? ($this->role === 'admin' ? 'Admin' : 'User');
    }

    public function sendEmailVerificationNotification(): void
    {
        if (app()->environment('production') && config('mail.default') === 'log') {
            throw new \RuntimeException('Email notifications are disabled because the production mailer is configured to log.');
        }

        $this->notify(new VerifyEmail);
    }

    public function testResult(): HasOne
    {
        return $this->hasOne(TestResult::class);
    }

    public function testAttempts(): HasMany
    {
        return $this->hasMany(TestAttempt::class);
    }

    public function tugas(): HasMany
    {
        return $this->hasMany(Tugas::class);
    }
}
