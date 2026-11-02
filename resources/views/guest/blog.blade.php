@extends('layouts.guest.app')

@section('title', 'Blog')

@section('content')
<section class="blog-hero">
    <div class="container">
        <div class="eyebrow">Blog</div>
        <h1>Artikel &amp; Tips</h1>
        <p>Kumpulan post terbaru dari Joymaker, bisa difilter berdasarkan kategori.</p>
    </div>
</section>

<section class="blog-section container">
    {{-- Daftar kategori: data dari Query Builder (LEFT JOIN + COUNT) --}}
    <div class="chips">
        <a href="{{ route('blog') }}" class="chip {{ $activeSlug ? '' : 'active' }}">Semua</a>
        @foreach ($categories as $cat)
            <a href="{{ route('blog', ['category' => $cat->slug]) }}"
               class="chip {{ $activeSlug === $cat->slug ? 'active' : '' }}">
                {{ $cat->name }} <small>({{ $cat->posts_count }})</small>
            </a>
        @endforeach
    </div>

    {{-- Daftar post: data dari Eloquent (relasi belongsTo ke kategori) --}}
    @if ($posts->count())
        <div class="post-grid">
            @foreach ($posts as $post)
                <article class="post-card">
                    <div class="post-thumb"><i class="fa-regular fa-newspaper"></i></div>
                    <div class="post-body">
                        <div class="post-cat">{{ $post->category->name }}</div>
                        <h3>{{ $post->title }}</h3>
                        <p>{{ \Illuminate\Support\Str::limit($post->content, 140) }}</p>
                        <div class="post-meta"><i class="fa-regular fa-calendar"></i> {{ $post->created_at->format('d M Y') }}</div>
                    </div>
                </article>
            @endforeach
        </div>

        <div class="blog-pagination">{{ $posts->links() }}</div>
    @else
        <div class="blog-empty">Belum ada post{{ $activeSlug ? ' pada kategori ini' : '' }}.</div>
    @endif
</section>
@endsection
