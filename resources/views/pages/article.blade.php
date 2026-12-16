@extends('layouts.app')

@section('title', $article->title)
@section('meta_description', $article->excerpt)
@section('content')
<article class="article-detail">
    <div class="container article-container">
        <a class="back-link" href="{{ route('education') }}">← Kembali ke edukasi</a>
        <div class="article-detail-meta"><span>{{ $article->category?->name ?? 'Edukasi' }}</span><span>{{ $article->published_at?->translatedFormat('d F Y') }}</span></div>
        <h1>{{ $article->title }}</h1><p class="article-deck">{{ $article->excerpt }}</p>
        <div class="article-detail-art"><span>SEHAT LAMPUNG <i>•</i> PANDUAN PUBLIK</span><div aria-hidden="true">✳</div></div>
        <div class="article-body">{!! nl2br(e($article->body)) !!}</div>
        <aside class="article-source-note"><b>Catatan editorial</b><p>Artikel ini merupakan materi edukasi independen. Untuk informasi produk terkini dan tindakan kesehatan, rujuk sumber resmi atau tenaga kesehatan yang berwenang.</p><a href="{{ route('product-check') }}">Periksa melalui kanal resmi <span>→</span></a></aside>
    </div>
</article>
@endsection
