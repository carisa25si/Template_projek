<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class GuestController extends Controller
{
    /**
     * Halaman Home guest. Data diambil dari dua CRUD admin:
     *  - kategori : Query Builder (leftJoinSub)
     *  - produk   : Eloquent (eager loading + nested where)
     * Admin menambah / mengubah / menghapus data, halaman ini langsung ikut berubah.
     */
    public function index(Request $request)
    {
        $slug = $request->query('kategori');
        $cari = $request->query('q');

        // Jika migrasi belum dijalankan, halaman tetap tampil (kosong) dan tidak error.
        if (! Schema::hasTable('kategoris') || ! Schema::hasTable('katalogs')) {
            return view('guest.DashboardGuest', [
                'kategoris' => collect(),
                'produks'   => new LengthAwarePaginator([], 0, 8),
                'slug'      => $slug,
                'cari'      => $cari,
            ]);
        }

        // Query Builder: hitung produk per kategori di subquery, lalu leftJoin ke kategori.
        // (tanpa groupBy di query utama, jadi aman untuk MySQL / MariaDB mode ONLY_FULL_GROUP_BY)
        $jumlah = DB::table('katalogs')
            ->select('kategori_id', DB::raw('COUNT(*) as jumlah_produk'))
            ->groupBy('kategori_id');

        $kategoris = DB::table('kategoris')
            ->leftJoinSub($jumlah, 'jml', 'jml.kategori_id', '=', 'kategoris.id')
            ->select('kategoris.*', DB::raw('COALESCE(jml.jumlah_produk, 0) as jumlah_produk'))
            ->orderBy('kategoris.nama')
            ->get();

        // Eloquent: produk, bisa difilter per kategori dan dicari
        $relasi = Schema::hasTable('katalog_images') ? ['kategori', 'images'] : ['kategori'];

        $produks = Katalog::with($relasi)
            ->when($slug, fn ($query) => $query->whereHas('kategori', fn ($k) => $k->where('slug', $slug)))
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('tipe', 'like', "%{$cari}%");
                });
            })
            ->latest()
            ->paginate(8)
            ->withQueryString();

        return view('guest.DashboardGuest', compact('kategoris', 'produks', 'slug', 'cari'));
    }
}
