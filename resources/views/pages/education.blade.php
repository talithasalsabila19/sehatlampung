@extends('layouts.app')

@section('title', 'Pusat Edukasi')
@section('content')
<section class="page-hero page-hero-education"><div class="container"><div class="eyebrow">PENGETAHUAN YANG BISA DIPRAKTIKKAN</div><h1>Pahami produk.<br><em>Jaga orang tersayang.</em></h1><p>Bacaan ringkas dan bersumber tentang pangan, obat, kosmetik, obat tradisional, dan suplemen.</p></div></section>
<section class="section education-section"><div class="container">
    <form class="education-search" method="GET" action="{{ route('education') }}"><label class="sr-only" for="search-articles">Cari artikel</label><span aria-hidden="true">⌕</span><input id="search-articles" type="search" name="q" value="{{ request('q') }}" placeholder="Cari topik, produk, atau kata kunci"><button class="button button-primary" type="submit">Cari artikel</button></form>
    <div class="category-pills"><a @class(['selected' => !request('category')]) href="{{ route('education', request()->except('category')) }}">Semua topik</a>@foreach($categories as $category)<a @class(['selected' => request('category') === $category->slug]) href="{{ route('education', array_merge(request()->except('page'), ['category' => $category->slug])) }}">{{ $category->name }}</a>@endforeach</div>
    @if($articles->isNotEmpty())
        <div class="article-grid education-grid">
        @foreach($articles as $article)
            <a class="article-card" href="{{ route('articles.show', $article->slug) }}"><div class="article-art art-{{ ($loop->index % 3) + 1 }}"><span>{{ str_pad((string) $articles->firstItem() + $loop->index, 2, '0', STR_PAD_LEFT) }}</span><div aria-hidden="true">{{ ['◌', '✳', '⌕'][$loop->index % 3] }}</div></div><div class="article-meta"><span>{{ $article->category?->name ?? 'Edukasi' }}</span><span>{{ $article->published_at?->translatedFormat('d M Y') }}</span></div><h3>{{ $article->title }}</h3><p>{{ $article->excerpt }}</p><span class="article-arrow">Baca selengkapnya <b>→</b></span></a>
        @endforeach
        </div>
    @else
        <div class="empty-state"><span>⌕</span><b>Belum ada artikel yang cocok.</b><p>Coba kata kunci atau kategori lain.</p><a class="text-link" href="{{ route('education') }}">Hapus filter <span>→</span></a></div>
    @endif
    <div class="pagination-wrap">{{ $articles->links() }}</div>
</div></section>
@endsection
