<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Category extends Model
{
    protected $fillable = ['name', 'slug'];

    /**
     * Satu kategori memiliki banyak post (one to many).
     * Foreign key otomatis: posts.category_id
     */
    public function posts(): HasMany
    {
        return $this->hasMany(Post::class);
    }
}
