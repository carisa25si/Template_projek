<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Http\UploadedFile;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;

#[Fillable(['name', 'email', 'password', 'role', 'avatar'])]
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
     * URL photo profile untuk ditampilkan di tag <img>.
     */
    public function avatarUrl(): string
    {
        if (! $this->avatar) {
            return asset('adminassets/images/avatar/avatar-1.jpg');
        }

        if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
            return $this->avatar;
        }

        if (str_starts_with($this->avatar, 'adminassets/') || str_starts_with($this->avatar, 'guestassets/')) {
            return asset($this->avatar);
        }

        return asset('storage/' . ltrim($this->avatar, '/'));
    }

    /**
     * Simpan photo profile baru ke disk public dan hapus file lama jika ada.
     */
    public function replaceAvatar(UploadedFile $file): string
    {
        $this->deleteStoredAvatar();
        $path = $file->store('avatars', 'public');
        $this->avatar = $path;

        return $path;
    }

    /**
     * Hapus file photo profile dari disk public jika berasal dari upload storage.
     */
    public function deleteStoredAvatar(): void
    {
        if (
            $this->avatar
            && ! str_starts_with($this->avatar, 'http://')
            && ! str_starts_with($this->avatar, 'https://')
            && ! str_starts_with($this->avatar, 'adminassets/')
            && ! str_starts_with($this->avatar, 'guestassets/')
        ) {
            Storage::disk('public')->delete($this->avatar);
        }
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
