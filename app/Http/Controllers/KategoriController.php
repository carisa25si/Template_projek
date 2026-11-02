<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CRUD 2: Kategori, SELURUHNYA memakai Query Builder (DB::table), tanpa model Eloquent.
 */
class KategoriController extends Controller
{
    private array $pesan = [
        'required' => ':attribute wajib diisi.',
        'string'   => ':attribute harus berupa teks.',
        'max'      => ':attribute maksimal :max karakter.',
        'unique'   => ':attribute sudah dipakai.',
        'url'      => 'Format :attribute tidak valid (harus diawali http:// atau https://).',
    ];

    private array $atribut = [
        'nama'       => 'Nama kategori',
        'slug'       => 'Slug (dibuat dari nama)',
        'deskripsi'  => 'Deskripsi',
        'gambar_url' => 'URL gambar',
    ];

    /**
     * Daftar kategori + jumlah produk di tiap kategori.
     * Fokus: leftJoinSub, groupBy, where + nested where (closure), paginate.
     */
    public function index(Request $request)
    {
        $cari = $request->query('q');

        // hitung produk per kategori di subquery, lalu leftJoin ke kategori
        // (tanpa groupBy di query utama, aman untuk MySQL / MariaDB mode ONLY_FULL_GROUP_BY)
        $jumlah = DB::table('katalogs')
            ->select('kategori_id', DB::raw('COUNT(*) as jumlah_produk'))
            ->groupBy('kategori_id');

        $kategoris = DB::table('kategoris')
            // leftJoin: kategori yang belum punya produk tetap muncul (jumlah = 0)
            ->leftJoinSub($jumlah, 'jml', 'jml.kategori_id', '=', 'kategoris.id')
            ->select('kategoris.*', DB::raw('COALESCE(jml.jumlah_produk, 0) as jumlah_produk'))
            // nested where: WHERE (nama LIKE ... OR slug LIKE ...)
            ->when($cari, function ($query) use ($cari) {
                $query->where(function ($q) use ($cari) {
                    $q->where('kategoris.nama', 'like', "%{$cari}%")
                      ->orWhere('kategoris.slug', 'like', "%{$cari}%");
                });
            })
            ->orderBy('kategoris.nama')
            ->paginate(10)
            ->withQueryString();

        return view('admin.kategori.index', compact('kategoris', 'cari'));
    }

    public function create()
    {
        return view('admin.kategori.create');
    }

    public function store(Request $request)
    {
        $request->merge(['slug' => Str::slug((string) $request->nama)]);

        $data = $request->validate([
            'nama'       => 'required|string|max:100|unique:kategoris,nama',
            'slug'       => 'required|max:120|unique:kategoris,slug',
            'deskripsi'  => 'nullable|string|max:150',
            'gambar_url' => 'nullable|url|max:500',
        ], $this->pesan, $this->atribut);

        // Query Builder tidak mengisi created_at / updated_at otomatis
        DB::table('kategoris')->insert($data + [
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit(string $id)
    {
        $kategori = $this->cari($id);

        return view('admin.kategori.edit', compact('kategori'));
    }

    public function update(Request $request, string $id)
    {
        $kategori = $this->cari($id);

        $request->merge(['slug' => Str::slug((string) $request->nama)]);

        $data = $request->validate([
            'nama'       => ['required', 'string', 'max:100', Rule::unique('kategoris', 'nama')->ignore($kategori->id)],
            'slug'       => ['required', 'max:120', Rule::unique('kategoris', 'slug')->ignore($kategori->id)],
            'deskripsi'  => 'nullable|string|max:150',
            'gambar_url' => 'nullable|url|max:500',
        ], $this->pesan, $this->atribut);

        DB::table('kategoris')
            ->where('id', $kategori->id)
            ->update($data + ['updated_at' => now()]);

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $kategori = $this->cari($id);

        // kategori yang masih dipakai produk tidak boleh dihapus
        $dipakai = DB::table('katalogs')->where('kategori_id', $kategori->id)->count();

        if ($dipakai > 0) {
            return redirect()->route('kategori.index')
                ->with('error', "Kategori \"{$kategori->nama}\" masih dipakai {$dipakai} produk. Pindahkan atau hapus produknya dulu.");
        }

        DB::table('kategoris')->where('id', $kategori->id)->delete();

        return redirect()->route('kategori.index')->with('success', 'Kategori berhasil dihapus.');
    }

    /** Ambil satu baris kategori, 404 jika tidak ada (Query Builder tidak punya firstOrFail). */
    private function cari(string $id): object
    {
        $kategori = DB::table('kategoris')->where('id', $id)->first();
        abort_if(! $kategori, 404);

        return $kategori;
    }
}
