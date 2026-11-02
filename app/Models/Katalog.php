<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Katalog extends Model
{
    protected $fillable = [
        'kategori_id', 'nama', 'tipe', 'harga', 'harga_coret', 'label', 'gambar_url',
    ];

    /** Pilihan label untuk form admin. */
    public const LABEL = ['Sale', 'Baru', 'Best seller'];

    /** Satu produk dimiliki satu kategori. */
    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class);
    }

    /** $katalog->harga_rupiah  => "Rp349.000" */
    protected function hargaRupiah(): Attribute
    {
        return Attribute::get(fn () => 'Rp' . number_format($this->harga, 0, ',', '.'));
    }

    /** $katalog->harga_coret_rupiah => "Rp429.000" atau null */
    protected function hargaCoretRupiah(): Attribute
    {
        return Attribute::get(fn () => $this->harga_coret
            ? 'Rp' . number_format($this->harga_coret, 0, ',', '.')
            : null);
    }
}
