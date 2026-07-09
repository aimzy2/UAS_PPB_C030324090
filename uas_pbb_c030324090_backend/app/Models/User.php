<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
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
        ];
    }

    // ---- Helpers ----

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isMahasiswa(): bool
    {
        return $this->role === 'mahasiswa';
    }

    // ---- Relationships ----

    public function profile(): HasOne
    {
        return $this->hasOne(PendaftarProfile::class);
    }

    public function alamat(): HasOne
    {
        return $this->hasOne(PendaftarAlamat::class);
    }

    public function ortu(): HasOne
    {
        return $this->hasOne(PendaftarOrtu::class);
    }

    public function sekolah(): HasOne
    {
        return $this->hasOne(PendaftarSekolah::class);
    }

    public function biaya(): HasOne
    {
        return $this->hasOne(PendaftarBiaya::class);
    }

    public function activityLogs(): HasMany
    {
        return $this->hasMany(ActivityLog::class);
    }
}
