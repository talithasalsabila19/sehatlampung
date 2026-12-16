<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Informasi independen untuk memahami keamanan pangan dan obat di Lampung.')">
    <meta name="theme-color" content="#142d4e">
    <title>@yield('title', 'SEHAT LAMPUNG') — Informasi Kesehatan Publik</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('head')
</head>
<body>
    <a class="skip-link" href="#main">Lewati ke konten</a>
    <div class="topline">Platform edukasi independen &nbsp;·&nbsp; Bukan situs resmi BPOM</div>
    <header class="site-header">
        <div class="container nav-wrap">
            <a class="brand" href="{{ route('home') }}" aria-label="SEHAT LAMPUNG beranda">
                <span class="brand-mark" aria-hidden="true">S</span>
                <span>SEHAT<span class="brand-light"> LAMPUNG</span><small>PUBLIC HEALTH • FOOD SAFETY</small></span>
            </a>
            <button class="menu-toggle" type="button" aria-expanded="false" aria-controls="primary-nav">Menu</button>
            <nav class="primary-nav" id="primary-nav" aria-label="Navigasi utama">
                <a @class(['active' => request()->routeIs('home')]) href="{{ route('home') }}">Beranda</a>
                <a @class(['active' => request()->routeIs('dashboard')]) href="{{ route('dashboard') }}">Data publik</a>
                <a @class(['active' => request()->routeIs('map')]) href="{{ route('map') }}">Peta</a>
                <a @class(['active' => request()->routeIs('education', 'articles.show')]) href="{{ route('education') }}">Edukasi</a>
                <a @class(['active' => request()->routeIs('product-check')]) href="{{ route('product-check') }}">Cek produk</a>
            </nav>
            <a class="nav-cta" href="{{ route('help') }}">Lapor & bantuan <span aria-hidden="true">↗</span></a>
        </div>
    </header>
    @if (\App\Models\Dataset::query()->where('is_simulated', true)->where('status', 'published')->exists())
        <div class="simulation-bar"><span class="simulation-dot"></span> DATA SIMULASI ditampilkan pada sebagian visualisasi — periksa label di setiap dataset.</div>
    @endif
    @if (session('success'))
        <div class="container"><div class="flash-success" role="status">{{ session('success') }}</div></div>
    @endif
    <main id="main">@yield('content')</main>
    <footer class="site-footer">
        <div class="container footer-grid">
            <div class="footer-about">
                <a class="brand brand-footer" href="{{ route('home') }}"><span class="brand-mark">S</span><span>SEHAT<span class="brand-light"> LAMPUNG</span><small>INFORMASI PUBLIK INDEPENDEN</small></span></a>
                <p>Menghubungkan edukasi keamanan produk dengan data publik yang transparan untuk masyarakat Lampung.</p>
                <span class="independent-note">Tidak berafiliasi dengan BPOM atau instansi pemerintah.</span>
            </div>
            <div><h3>Jelajahi</h3><a href="{{ route('dashboard') }}">Dashboard data</a><a href="{{ route('map') }}">Peta keamanan pangan</a><a href="{{ route('education') }}">Pusat edukasi</a></div>
            <div><h3>Bantuan</h3><a href="{{ route('product-check') }}">Cek legalitas produk</a><a href="{{ route('help') }}">Kanal pengaduan resmi</a><a href="{{ route('about') }}">Metodologi & sumber</a></div>
            <div class="footer-source"><h3>Sumber rujukan</h3><a href="https://data.pom.go.id/" target="_blank" rel="noopener noreferrer">Data BPOM ↗</a><a href="https://opendata.lampungprov.go.id/" target="_blank" rel="noopener noreferrer">Satu Data Lampung ↗</a><a href="https://lampung.bps.go.id/" target="_blank" rel="noopener noreferrer">BPS Lampung ↗</a></div>
        </div>
        <div class="container footer-bottom"><span>© {{ date('Y') }} SEHAT LAMPUNG</span><span>Informasi edukatif, bukan pengganti konsultasi tenaga kesehatan.</span><a href="{{ route('login') }}">Admin</a></div>
    </footer>
    @stack('scripts')
</body>
</html>
