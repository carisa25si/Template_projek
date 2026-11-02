<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

/**
 * Model ini hanya dipakai untuk mendefinisikan relasi.
 * CRUD kategori sendiri ditulis dengan Query Builder (lihat KategoriController).
 */
class Kategori extends Model
{
    protected $fillable = ['nama', 'slug', 'deskripsi', 'gambar_url'];

    /** Satu kategori punya banyak produk katalog. */
    public function katalogs(): HasMany
    {
        return $this->hasMany(Katalog::class);
    }
}
