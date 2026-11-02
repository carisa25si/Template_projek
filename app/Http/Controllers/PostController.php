<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Post;
use Illuminate\Http\Request;

/**
 * CRUD 1 - memakai ELOQUENT ORM
 */
class PostController extends Controller
{
    private array $pesan = [
        'required' => ':attribute wajib diisi.',
        'string'   => ':attribute harus berupa teks.',
        'max'      => ':attribute maksimal :max karakter.',
        'exists'   => ':attribute yang dipilih tidak valid.',
    ];

    private array $atribut = [
        'category_id' => 'Kategori',
        'title'       => 'Judul',
        'content'     => 'Isi post',
    ];

    /**
     * Read: daftar post + kategorinya (eager loading), dengan pencarian.
     */
    public function index(Request $request)
    {
        $data['dataPost'] = Post::with('category')   // eager loading: hindari N+1 query
            ->when($request->q, function ($query, $q) {
                // nested where  ->  WHERE (title LIKE ? OR category.name LIKE ?)
                $query->where(function ($sub) use ($q) {
                    $sub->where('title', 'like', "%{$q}%")
                        ->orWhereHas('category', fn ($c) => $c->where('name', 'like', "%{$q}%"));
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.post.index', $data);
    }

    /**
     * Form tambah post.
     */
    public function create()
    {
        $data['dataCategory'] = Category::orderBy('name')->get();
        return view('admin.post.create', $data);
    }

    /**
     * Create: simpan post baru.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:150',
            'content'     => 'required|string',
        ], $this->pesan, $this->atribut);

        Post::create($validated);   // mass assignment (lihat $fillable di model Post)

        return redirect()->route('posts.index')->with('success', 'Penambahan Data Berhasil!');
    }

    /**
     * Form edit post (route model binding: Post $post otomatis dicari berdasarkan id).
     */
    public function edit(Post $post)
    {
        $data['dataPost']     = $post;
        $data['dataCategory'] = Category::orderBy('name')->get();
        return view('admin.post.edit', $data);
    }

    /**
     * Update: simpan perubahan post.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'title'       => 'required|string|max:150',
            'content'     => 'required|string',
        ], $this->pesan, $this->atribut);

        $post->update($validated);

        return redirect()->route('posts.index')->with('success', 'Perubahan Data Berhasil!');
    }

    /**
     * Delete: hapus post.
     */
    public function destroy(Post $post)
    {
        $post->delete();

        return redirect()->route('posts.index')->with('success', 'Data berhasil dihapus');
    }
}
