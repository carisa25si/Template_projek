<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    /** Satu produk dapat memiliki banyak gambar hasil multiple upload. */
    public function images(): HasMany
    {
        return $this->hasMany(KatalogImage::class)->orderBy('urutan')->orderBy('id');
    }

    /** Seluruh URL gambar produk (gabungan multiple upload dan gambar_url opsional). */
    public function allImageUrls(): array
    {
        $urls = $this->images->map(fn (KatalogImage $img) => $img->url())->all();

        if ($this->gambar_url) {
            $urls[] = $this->gambar_url;
        }

        return $urls !== [] ? $urls : [asset('guestassets/images/joymaker.png')];
    }

    /** URL gambar utama produk untuk thumbnail admin / tampilan awal guest. */
    public function primaryImageUrl(): string
    {
        return $this->allImageUrls()[0];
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
