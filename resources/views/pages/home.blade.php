@extends('layouts.app')

@section('title', 'Informasi Kesehatan Publik Lampung')
@section('meta_description', 'Edukasi keamanan obat dan pangan serta analisis data publik Lampung yang terbuka dan transparan.')

@section('content')
<section class="hero">
    <div class="container hero-grid">
        <div class="hero-copy">
            <div class="eyebrow"><span class="eyebrow-line"></span> LITERASI KESEHATAN, BERBASIS DATA</div>
            <h1>Lebih yakin memilih.<br><em>Lebih sehat bersama.</em></h1>
            <p class="hero-lead">Panduan keamanan pangan dan produk kesehatan, dilengkapi data publik yang mudah dipahami untuk seluruh Lampung.</p>
            <div class="hero-actions"><a class="button button-primary" href="{{ route('education') }}">Mulai belajar <span>→</span></a><a class="button button-quiet" href="{{ route('dashboard') }}">Jelajahi data <span>↗</span></a></div>
            <div class="hero-proof"><span class="proof-icon">✓</span><span>Informasi terbuka, sumber jelas, tanpa klaim berlebihan</span></div>
        </div>
        <div class="hero-visual" aria-label="Ilustrasi daun dan pangan segar">
            <div class="visual-orbit orbit-one"></div><div class="visual-orbit orbit-two"></div>
            <div class="visual-card visual-card-top"><span class="visual-card-icon">✳</span><span><b>Pahami label</b><small>Kenali sebelum membeli</small></span></div>
            <svg class="hero-art" viewBox="0 0 480 430" role="img" aria-label="Ilustrasi piring pangan dan daun">
                <defs><linearGradient id="plate" x1="0" x2="1" y1="0" y2="1"><stop stop-color="#fff"/><stop offset="1" stop-color="#e7f4f0"/></linearGradient><linearGradient id="leaf" x1="0" x2="1"><stop stop-color="#238c83"/><stop offset="1" stop-color="#76b9a2"/></linearGradient></defs>
                <ellipse cx="249" cy="359" rx="157" ry="25" fill="#102a43" opacity=".09"/>
                <circle cx="244" cy="222" r="152" fill="#e7f4f0"/>
                <circle cx="244" cy="218" r="119" fill="url(#plate)" stroke="#d7e8e2" stroke-width="2"/>
                <circle cx="244" cy="218" r="81" fill="#f3f6e8"/>
                <path d="M183 208c24-44 66-59 106-35 22 13 32 37 19 60-13 22-50 37-84 26-28-9-53-27-41-51Z" fill="#d6a94f"/>
                <path d="M191 212c22-21 45-26 72-20 12 3 26 15 34 29-19 18-56 30-88 17-11-5-19-14-18-26Z" fill="#f5d485"/>
                <path d="M241 174c-6-35 14-67 51-84 2 34-8 63-41 87" fill="url(#leaf)"/>
                <path d="M249 174c12-46 46-61 80-55-15 33-41 53-75 63" fill="#84b891"/>
                <path d="M237 171c-28-35-25-67-2-96 20 31 22 63 8 96" fill="#a2c78d"/>
                <path d="M250 174c11-22 26-38 49-49" fill="none" stroke="#f8fcf8" stroke-width="3"/>
                <path d="M238 170c1-26-2-49-9-70" fill="none" stroke="#f8fcf8" stroke-width="3"/>
                <path d="M219 252c-19 9-30 20-40 39M280 254c14 8 22 19 29 32" fill="none" stroke="#238c83" stroke-width="7" stroke-linecap="round"/>
                <circle cx="187" cy="294" r="11" fill="#d6a94f"/><circle cx="309" cy="294" r="9" fill="#d97655"/>
                <path d="M116 192c-13-12-17-31-10-47 15 7 24 22 22 38M356 134c4-17 18-30 35-33 0 18-10 33-26 40" fill="#238c83" opacity=".72"/>
                <circle cx="358" cy="288" r="30" fill="#fff" stroke="#e8efeb" stroke-width="2"/><path d="m348 288 8 8 15-17" fill="none" stroke="#238c83" stroke-width="4" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
            <div class="visual-card visual-card-bottom"><span class="visual-stat">15</span><span><b>Kabupaten & kota</b><small>tercakup di Lampung</small></span></div>
            <div class="hero-stamp">SEHAT<br><span>DIMULAI DARI<br>INFORMASI</span></div>
        </div>
    </div>
</section>

<section class="trust-strip"><div class="container trust-inner"><span>INFORMASI YANG BISA DITELUSURI</span><span><b>01</b> Edukasi independen</span><span><b>02</b> Rujukan transparan</span><span><b>03</b> Data tanpa rekayasa</span></div></section>

<section class="section section-intro">
    <div class="container intro-grid">
        <div><div class="eyebrow">MENGAPA SEHAT LAMPUNG</div><h2>Informasi baik membuat<br>keputusan lebih bijak.</h2></div>
        <div class="intro-text"><p>Informasi keamanan produk tersebar di banyak tempat. Kami merangkumnya menjadi panduan yang lebih mudah dipahami, sambil menunjukkan sumber dan keterbatasan setiap data.</p><a class="text-link" href="{{ route('about') }}">Kenali metodologi kami <span>→</span></a></div>
    </div>
    <div class="container feature-grid">
        <article class="feature-card"><span class="feature-number">01</span><div class="feature-icon icon-mint">⌕</div><h3>Cek sebelum memilih</h3><p>Kenali informasi label, izin edar, dan kanal pemeriksaan resmi.</p><a href="{{ route('product-check') }}">Panduan cek produk <span>↗</span></a></article>
        <article class="feature-card feature-card-dark"><span class="feature-number">02</span><div class="feature-icon icon-gold">▥</div><h3>Lihat konteks data</h3><p>Jelajahi indikator publik dengan filter wilayah dan sumber yang jelas.</p><a href="{{ route('dashboard') }}">Buka dashboard <span>↗</span></a></article>
        <article class="feature-card"><span class="feature-number">03</span><div class="feature-icon icon-blue">⌖</div><h3>Belajar lebih luas</h3><p>Temukan bacaan praktis seputar pangan, obat, dan produk kesehatan.</p><a href="{{ route('education') }}">Baca edukasi <span>↗</span></a></article>
    </div>
</section>

<section class="section section-data">
    <div class="container">
        <div class="section-heading"><div><div class="eyebrow">DATA PUBLIK LAMPUNG</div><h2>Angka dengan konteks.</h2></div><a class="text-link" href="{{ route('dashboard') }}">Lihat semua data <span>→</span></a></div>
        <div class="data-overview">
            <div class="data-overview-copy"><span class="data-kicker">RUANG DATA TERBUKA</span><h3>Transparan dari sumber hingga satuan.</h3><p>Setiap nilai ditampilkan bersama periode, wilayah, definisi, sumber, dan status verifikasinya. Jika data belum tersedia, kami akan menyatakannya.</p><a href="{{ route('dashboard') }}" class="button button-light">Jelajahi dashboard <span>→</span></a></div>
            <div class="data-metrics">
                <div class="metric-item"><span class="metric-label">WILAYAH TERDAFTAR</span><strong>{{ number_format($regionCount) }}</strong><small>kabupaten & kota</small></div>
                <div class="metric-item"><span class="metric-label">DATA TERSEDIA</span><strong>{{ number_format($valueCount) }}</strong><small>{{ $hasSimulation ? 'rekaman contoh · DATA SIMULASI' : 'nilai dengan status publik' }}</small></div>
                <div class="metric-item metric-wide"><span class="metric-label">DATASET DIPUBLIKASIKAN</span><strong>{{ number_format($datasetCount) }}</strong><small>lihat label simulasi pada masing-masing dataset</small></div>
                <div class="metric-mark" aria-hidden="true">↗</div>
            </div>
        </div>
        @if($hasSimulation)<p class="data-note"><b>DATA SIMULASI:</b> angka demonstrasi pada dashboard tidak menggambarkan kondisi pengawasan nyata.</p>@endif
    </div>
</section>

<section class="section section-education">
    <div class="container">
        <div class="section-heading"><div><div class="eyebrow">PUSAT EDUKASI</div><h2>Pengetahuan untuk sehari-hari.</h2></div><a class="text-link" href="{{ route('education') }}">Semua artikel <span>→</span></a></div>
        @if($latestArticles->isNotEmpty())
            <div class="article-grid">
                @foreach($latestArticles as $article)
                    <a class="article-card" href="{{ route('articles.show', $article->slug) }}">
                        <div class="article-art art-{{ $loop->iteration }}"><span>{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span><div aria-hidden="true">{{ ['◌', '✳', '⌕'][$loop->index] }}</div></div>
                        <div class="article-meta"><span>{{ $article->category?->name ?? 'Edukasi' }}</span><span>{{ $article->published_at?->translatedFormat('d M Y') }}</span></div>
                        <h3>{{ $article->title }}</h3><p>{{ $article->excerpt }}</p><span class="article-arrow">Baca selengkapnya <b>→</b></span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-state">Artikel edukasi akan ditampilkan di sini setelah diterbitkan oleh editor.</div>
        @endif
    </div>
</section>

<section class="klik-section"><div class="container klik-grid"><div><div class="eyebrow eyebrow-light">PANDUAN PRAKTIS</div><h2>Ingat Cek KLIK.<br>Mulai dari hal sederhana.</h2><p>Empat hal yang layak diperiksa sebelum memilih produk pangan olahan.</p><a class="button button-gold" href="{{ route('education') }}">Pelajari Cek KLIK <span>→</span></a></div><div class="klik-steps">
    <div><span>K</span><p><b>Kemasan</b><small>Pastikan utuh dan tidak rusak.</small></p></div><div><span>L</span><p><b>Label</b><small>Baca informasi produk dengan cermat.</small></p></div><div><span>I</span><p><b>Izin edar</b><small>Periksa melalui kanal resmi BPOM.</small></p></div><div><span>K</span><p><b>Kedaluwarsa</b><small>Perhatikan tanggal sebelum digunakan.</small></p></div>
</div></div></section>
@endsection
