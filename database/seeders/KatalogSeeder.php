<?php

namespace Database\Seeders;

use App\Models\Katalog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Isi awal: 3 kategori (Query Builder) dan 8 produk (Eloquent),
 * sama dengan data statis yang sebelumnya ditulis manual di DashboardGuest.
 * Aman dijalankan berulang:  php artisan db:seed --class=KatalogSeeder
 */
class KatalogSeeder extends Seeder
{
    public function run(): void
    {
        $kategoris = [
            ['nama' => "Women's",     'slug' => 'womens',      'deskripsi' => 'Koleksi terbaru',     'gambar_url' => 'https://images.unsplash.com/photo-1483985988355-763728e1935b?auto=format&fit=crop&w=700&q=80'],
            ['nama' => 'Accessories', 'slug' => 'accessories', 'deskripsi' => 'Detail yang berarti', 'gambar_url' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?auto=format&fit=crop&w=700&q=80'],
            ['nama' => "Men's",       'slug' => 'mens',        'deskripsi' => 'Gaya sehari-hari',    'gambar_url' => 'https://images.unsplash.com/photo-1516257984-b1b4d707412e?auto=format&fit=crop&w=700&q=80'],
        ];

        // Query Builder
        foreach ($kategoris as $k) {
            DB::table('kategoris')->updateOrInsert(
                ['slug' => $k['slug']],
                $k + ['created_at' => now(), 'updated_at' => now()]
            );
        }

        $id = DB::table('kategoris')->pluck('id', 'slug');

        $img = fn (string $photo) => "https://images.unsplash.com/{$photo}?auto=format&fit=crop&w=650&q=80";

        $produks = [
            ['mens',        'Classic Minimal Watch',  'Lifestyle',    349000, 429000, 'Sale',        'photo-1523275335684-37898b6baf30'],
            ['womens',      'Everyday Shoulder Bag',  'Tas',          279000, null,   'Baru',        'photo-1548036328-c9fa89d128fa'],
            ['accessories', 'Everyday Sunglasses',    'Aksesori',     159000, null,   null,          'photo-1509319117193-57bab727e09d'],
            ['womens',      'Soft Neutral Outfit',    'Fashion',      299000, null,   'Best seller', 'photo-1490481651871-ab68de25d43d'],
            ['mens',        'Casual Streetwear',      'Fashion pria', 389000, null,   null,          'photo-1529139574466-a303027c1d8b'],
            ['accessories', 'Golden Simple Necklace', 'Perhiasan',    129000, null,   'Baru',        'photo-1611652022419-a9419f74343d'],
            ['womens',      'Daily Comfort Shoes',    'Footwear',     319000, null,   null,          'photo-1543163521-1bf539c55dd2'],
            ['mens',        'Everyday Basic Tee',     'Essentials',   119000, null,   null,          'photo-1521572163474-6864f9cf17ab'],
        ];

        // Eloquent
        foreach ($produks as [$slug, $nama, $tipe, $harga, $coret, $label, $foto]) {
            Katalog::updateOrCreate(
                ['nama' => $nama],
                [
                    'kategori_id' => $id[$slug],
                    'tipe'        => $tipe,
                    'harga'       => $harga,
                    'harga_coret' => $coret,
                    'label'       => $label,
                    'gambar_url'  => $img($foto),
                ]
            );
        }
    }
}
