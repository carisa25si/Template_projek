<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * CRUD 1: Katalog (produk yang tampil di guest), SELURUHNYA memakai Eloquent ORM.
 * Relasi: Katalog belongsTo Kategori.
 */
class KatalogController extends Controller
{
    private array $pesan = [
        'required' => ':attribute wajib diisi.',
        'string'   => ':attribute harus berupa teks.',
        'max'      => ':attribute maksimal :max karakter.',
        'integer'  => ':attribute harus berupa angka bulat.',
        'min'      => ':attribute minimal :min.',
        'gt'       => ':attribute harus lebih besar dari harga jual.',
        'exists'   => ':attribute tidak valid.',
        'in'       => ':attribute tidak valid.',
        'url'      => 'Format :attribute tidak valid (harus diawali http:// atau https://).',
    ];

    private array $atribut = [
        'kategori_id' => 'Kategori',
        'nama'        => 'Nama produk',
        'tipe'        => 'Tipe',
        'harga'       => 'Harga',
        'harga_coret' => 'Harga coret',
        'label'       => 'Label',
        'gambar_url'  => 'URL gambar',
    ];

    /**
     * Daftar produk. Eager loading with('kategori') + nested where (closure) + whereHas.
     */
    public function index(Request $request)
    {
        $cari = $request->query('q');

        $katalogs = Katalog::with('kategori')
            ->when($cari, function ($query) use ($cari) {
                // WHERE (nama LIKE ... OR tipe LIKE ... OR kategori.nama LIKE ...)
                $query->where(function ($q) use ($cari) {
                    $q->where('nama', 'like', "%{$cari}%")
                      ->orWhere('tipe', 'like', "%{$cari}%")
                      ->orWhereHas('kategori', fn ($k) => $k->where('nama', 'like', "%{$cari}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.katalog.index', compact('katalogs', 'cari'));
    }

    public function create()
    {
        return view('admin.katalog.create', ['kategoris' => $this->daftarKategori()]);
    }

    public function store(Request $request)
    {
        Katalog::create($this->validasi($request));

        return redirect()->route('katalog.index')
            ->with('success', 'Produk berhasil ditambahkan dan langsung tampil di halaman Guest.');
    }

    public function edit(Katalog $katalog)
    {
        return view('admin.katalog.edit', [
            'katalog'   => $katalog,
            'kategoris' => $this->daftarKategori(),
        ]);
    }

    public function update(Request $request, Katalog $katalog)
    {
        $katalog->update($this->validasi($request));

        return redirect()->route('katalog.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Katalog $katalog)
    {
        $katalog->delete();

        return redirect()->route('katalog.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        return $request->validate([
            'kategori_id' => 'required|exists:kategoris,id',
            'nama'        => 'required|string|max:150',
            'tipe'        => 'nullable|string|max:80',
            'harga'       => 'required|integer|min:0',
            'harga_coret' => 'nullable|integer|gt:harga',
            'label'       => 'nullable|in:' . implode(',', Katalog::LABEL),
            'gambar_url'  => 'nullable|url|max:500',
        ], $this->pesan, $this->atribut);
    }

    /** Isi dropdown kategori. Kategori dikelola dengan Query Builder, jadi dibaca dengan DB::table juga. */
    private function daftarKategori()
    {
        return DB::table('kategoris')->orderBy('nama')->get(['id', 'nama']);
    }
}
