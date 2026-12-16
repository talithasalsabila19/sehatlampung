@extends('layouts.app')

@section('title', 'Panduan Cek Produk')
@section('content')
<section class="page-hero page-hero-product"><div class="container"><div class="eyebrow">CEK LEGALITAS PRODUK</div><h1>Periksa dari<br><em>sumber resmi.</em></h1><p>SEHAT LAMPUNG tidak terhubung ke basis data registrasi BPOM dan tidak menerbitkan hasil legalitas.</p></div></section>
<section class="section product-section"><div class="container product-grid">
    <div class="product-main">
        <div class="notice notice-caution"><span class="notice-icon">i</span><div><b>Pemeriksaan resmi dilakukan di situs BPOM.</b><p>Pencarian pada halaman ini tidak melakukan verifikasi dan tidak menghasilkan status legalitas produk.</p></div></div>
        <form class="product-search" method="GET" action="{{ route('product-check') }}"><label for="product-query">Nama produk atau nomor izin edar</label><div><input id="product-query" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="160" placeholder="Contoh: nama produk atau nomor registrasi"><button class="button button-primary" type="submit">Siapkan pencarian</button></div><small>Istilah yang dimasukkan hanya ditampilkan di halaman ini; verifikasi dilakukan langsung oleh BPOM.</small></form>
        @if(!empty($filters['q']))
            <div class="notice notice-simulation"><b>TIDAK DIVERIFIKASI DI SITUS INI</b><span>“{{ $filters['q'] }}” belum diperiksa. Gunakan pencarian di portal BPOM untuk melihat informasi terbaru.</span></div>
        @endif
        <div class="official-check"><div class="official-logo">BPOM<span>RI</span></div><div><span class="eyebrow">KANAL PEMERIKSAAN RESMI</span><h2>Cek BPOM</h2><p>Telusuri nama produk atau nomor izin edar pada layanan resmi BPOM.</p><a class="button button-primary" href="https://cekbpom.pom.go.id/" target="_blank" rel="noopener noreferrer">Buka cekbpom.pom.go.id <span>↗</span></a></div></div>
    </div>
    <aside class="product-side"><span class="eyebrow">PANDUAN RINGKAS</span><h2>Kenali sebelum membeli.</h2><ol><li><b>Cek kemasan</b><span>Perhatikan segel dan kondisi fisik produk.</span></li><li><b>Baca label</b><span>Pastikan informasi produsen dan penggunaan jelas.</span></li><li><b>Periksa izin edar</b><span>Cocokkan informasi pada layanan resmi BPOM.</span></li><li><b>Periksa kedaluwarsa</b><span>Pastikan tanggal masih berlaku.</span></li></ol><a class="text-link" href="{{ route('education') }}">Baca panduan Cek KLIK <span>→</span></a></aside>
</div></section>
@endsection
