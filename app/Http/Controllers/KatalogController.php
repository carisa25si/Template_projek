<?php

namespace App\Http\Controllers;

use App\Models\Katalog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * CRUD 1: Katalog (produk yang tampil di guest), SELURUHNYA memakai Eloquent ORM.
 * Relasi: Katalog belongsTo Kategori, Katalog hasMany KatalogImage.
 */
class KatalogController extends Controller
{
    private array $pesan = [
        'required'       => ':attribute wajib diisi.',
        'string'         => ':attribute harus berupa teks.',
        'max'            => ':attribute maksimal :max karakter.',
        'integer'        => ':attribute harus berupa angka bulat.',
        'min'            => ':attribute minimal :min.',
        'gt'             => ':attribute harus lebih besar dari harga jual.',
        'exists'         => ':attribute tidak valid.',
        'in'             => ':attribute tidak valid.',
        'url'            => 'Format :attribute tidak valid (harus diawali http:// atau https://).',
        'array'          => ':attribute harus berupa daftar file.',
        'images.*.image' => 'Setiap file gambar produk harus berupa gambar.',
        'images.*.mimes' => 'Format gambar produk harus jpg, jpeg, png, atau webp.',
        'images.*.max'   => 'Ukuran tiap gambar produk maksimal 2 MB.',
    ];

    private array $atribut = [
        'kategori_id' => 'Kategori',
        'nama'        => 'Nama produk',
        'tipe'        => 'Tipe',
        'harga'       => 'Harga',
        'harga_coret' => 'Harga coret',
        'label'       => 'Label',
        'gambar_url'  => 'URL gambar',
        'images'      => 'Gambar produk',
    ];

    /**
     * Daftar produk. Eager loading with(['kategori', 'images']) + nested where + whereHas.
     */
    public function index(Request $request)
    {
        $cari = $request->query('q');

        $katalogs = Katalog::with(['kategori', 'images'])
            ->when($cari, function ($query) use ($cari) {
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
        $data = $this->validasi($request);
        $katalog = Katalog::create($data);

        $this->simpanGambar($katalog, $request);

        return redirect()->route('katalog.index')
            ->with('success', 'Produk berhasil ditambahkan dan langsung tampil di halaman Guest.');
    }

    public function edit(Katalog $katalog)
    {
        $katalog->load('images');

        return view('admin.katalog.edit', [
            'katalog'   => $katalog,
            'kategoris' => $this->daftarKategori(),
        ]);
    }

    public function update(Request $request, Katalog $katalog)
    {
        $data = $this->validasi($request);
        $katalog->update($data);

        // Hapus gambar lama yang dicentang admin
        $hapusIds = $request->input('delete_images', []);
        if (is_array($hapusIds) && $hapusIds !== []) {
            $gambarDihapus = $katalog->images()->whereIn('id', $hapusIds)->get();
            foreach ($gambarDihapus as $gambar) {
                Storage::disk('public')->delete($gambar->path);
                $gambar->delete();
            }
        }

        $this->simpanGambar($katalog, $request);

        return redirect()->route('katalog.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Katalog $katalog)
    {
        $katalog->load('images');
        foreach ($katalog->images as $gambar) {
            Storage::disk('public')->delete($gambar->path);
        }

        $katalog->delete();

        return redirect()->route('katalog.index')->with('success', 'Produk berhasil dihapus.');
    }

    private function validasi(Request $request): array
    {
        $validated = $request->validate([
            'kategori_id'     => 'required|exists:kategoris,id',
            'nama'            => 'required|string|max:150',
            'tipe'            => 'nullable|string|max:80',
            'harga'           => 'required|integer|min:0',
            'harga_coret'     => 'nullable|integer|gt:harga',
            'label'           => 'nullable|in:' . implode(',', Katalog::LABEL),
            'gambar_url'      => 'nullable|url|max:500',
            'images'          => 'nullable|array',
            'images.*'        => 'image|mimes:jpg,jpeg,png,webp|max:2048',
            'delete_images'   => 'nullable|array',
            'delete_images.*' => 'integer',
        ], $this->pesan, $this->atribut);

        unset($validated['images'], $validated['delete_images']);

        return $validated;
    }

    /** Simpan satu atau lebih file gambar ke storage/app/public/katalogs dan tabel katalog_images. */
    private function simpanGambar(Katalog $katalog, Request $request): void
    {
        if (! $request->hasFile('images')) {
            return;
        }

        $urutan = ((int) $katalog->images()->max('urutan')) + 1;

        foreach ($request->file('images') as $file) {
            $path = $file->store('katalogs', 'public');
            $katalog->images()->create([
                'path'   => $path,
                'urutan' => $urutan++,
            ]);
        }
    }

    /** Isi dropdown kategori. Kategori dikelola dengan Query Builder, jadi dibaca dengan DB::table juga. */
    private function daftarKategori()
    {
        return DB::table('kategoris')->orderBy('nama')->get(['id', 'nama']);
    }
}
