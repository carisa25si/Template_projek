<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

/**
 * CRUD 2 - memakai QUERY BUILDER (DB::table), tanpa Model.
 */
class CategoryController extends Controller
{
    private array $pesan = [
        'required'    => ':attribute wajib diisi.',
        'max'         => ':attribute maksimal :max karakter.',
        'unique'      => ':attribute sudah digunakan.',
        'slug.unique' => 'Sudah ada kategori dengan nama yang serupa.',
    ];

    private array $atribut = [
        'name' => 'Nama kategori',
        'slug' => 'Slug',
    ];

    /**
     * Read: daftar kategori + jumlah post (LEFT JOIN), dengan pencarian.
     */
    public function index(Request $request)
    {
        $data['dataCategory'] = DB::table('categories')
            ->leftJoin('posts', 'posts.category_id', '=', 'categories.id')
            ->select('categories.*', DB::raw('COUNT(posts.id) as posts_count'))
            ->when($request->q, function ($query, $q) {
                // nested where  ->  WHERE (name LIKE ? OR slug LIKE ?)
                $query->where(function ($sub) use ($q) {
                    $sub->where('categories.name', 'like', "%{$q}%")
                        ->orWhere('categories.slug', 'like', "%{$q}%");
                });
            })
            ->groupBy('categories.id', 'categories.name', 'categories.slug', 'categories.created_at', 'categories.updated_at')
            ->orderBy('categories.name')
            ->paginate(10)
            ->withQueryString();

        return view('admin.category.index', $data);
    }

    /**
     * Form tambah kategori.
     */
    public function create()
    {
        return view('admin.category.create');
    }

    /**
     * Create: simpan kategori baru.
     */
    public function store(Request $request)
    {
        // slug dibuat otomatis dari nama
        $request->merge(['slug' => Str::slug((string) $request->name)]);

        $request->validate([
            'name' => 'required|max:100|unique:categories,name',
            'slug' => 'unique:categories,slug',
        ], $this->pesan, $this->atribut);

        // Query Builder TIDAK mengisi created_at / updated_at otomatis, jadi diisi manual.
        DB::table('categories')->insert([
            'name'       => $request->name,
            'slug'       => $request->slug,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return redirect()->route('categories.index')->with('success', 'Penambahan Data Berhasil!');
    }

    /**
     * Form edit kategori.
     */
    public function edit(string $id)
    {
        $data['dataCategory'] = $this->cariKategori($id);
        return view('admin.category.edit', $data);
    }

    /**
     * Update: simpan perubahan kategori.
     */
    public function update(Request $request, string $id)
    {
        $this->cariKategori($id);

        $request->merge(['slug' => Str::slug((string) $request->name)]);

        $request->validate([
            // unik, kecuali milik kategori ini sendiri
            'name' => ['required', 'max:100', Rule::unique('categories', 'name')->ignore($id)],
            'slug' => [Rule::unique('categories', 'slug')->ignore($id)],
        ], $this->pesan, $this->atribut);

        DB::table('categories')
            ->where('id', $id)
            ->update([
                'name'       => $request->name,
                'slug'       => $request->slug,
                'updated_at' => now(),
            ]);

        return redirect()->route('categories.index')->with('success', 'Perubahan Data Berhasil!');
    }

    /**
     * Delete: hapus kategori (ditolak jika masih dipakai post).
     */
    public function destroy(string $id)
    {
        $category = $this->cariKategori($id);

        $jumlahPost = DB::table('posts')->where('category_id', $id)->count();
        if ($jumlahPost > 0) {
            return redirect()->route('categories.index')
                ->with('error', "Kategori \"{$category->name}\" masih dipakai oleh {$jumlahPost} post, tidak dapat dihapus.");
        }

        DB::table('categories')->where('id', $id)->delete();

        return redirect()->route('categories.index')->with('success', 'Data berhasil dihapus');
    }

    /**
     * Query Builder tidak punya firstOrFail(), jadi 404 dibuat manual.
     */
    private function cariKategori(string $id): object
    {
        $category = DB::table('categories')->where('id', $id)->first();
        abort_if(is_null($category), 404);

        return $category;
    }
}
