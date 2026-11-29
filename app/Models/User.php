<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password', 'role'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Daftar role yang tersedia pada aplikasi.
     */
    public const ROLES = ['Super Admin', 'admin', 'mitra', 'Pelanggan', 'guest'];

    /**
     * Role yang diizinkan mengakses area admin.
     */
    public const ADMIN_ROLES = ['Super Admin', 'admin', 'mitra'];

    /**
     * Cek apakah user memiliki akses ke halaman admin.
     */
    public function canAccessAdmin(): bool
    {
        return in_array($this->role, self::ADMIN_ROLES, true);
    }

    /**
     * Cek apakah user berhak mengelola data user.
     */
    public function canManageUsers(): bool
    {
        return in_array($this->role, ['Super Admin', 'admin'], true);
    }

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
}
