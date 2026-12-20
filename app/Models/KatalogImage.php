<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class KatalogImage extends Model
{
    protected $fillable = [
        'katalog_id',
        'path',
        'urutan',
    ];

    public function katalog(): BelongsTo
    {
        return $this->belongsTo(Katalog::class);
    }

    /** URL publik gambar yang disimpan di storage/app/public. */
    public function url(): string
    {
        return asset('storage/' . ltrim($this->path, '/'));
    }
}
