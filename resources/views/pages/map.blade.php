@extends('layouts.app')

@section('title', 'Peta Keamanan Pangan Lampung')
@push('head')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endpush
@section('content')
<section class="page-hero page-hero-map"><div class="container"><div class="eyebrow">PETA INFORMASI WILAYAH</div><h1>Lampung, terlihat<br><em>lebih dekat.</em></h1><p>Jelajahi sebaran data publik berdasarkan wilayah. Titik peta merepresentasikan lokasi umum wilayah, bukan lokasi kejadian.</p></div></section>
<section class="section map-section"><div class="container">
    @if($hasSimulation)<div class="notice notice-simulation"><b>DATA SIMULASI</b><span>Sebagian hitungan pada peta merupakan data demonstrasi, bukan hasil pemeriksaan aktual.</span></div>@endif
    <form class="filter-panel filter-panel-map" method="GET" action="{{ route('map') }}"><label>Tahun<select name="year"><option value="">Semua tahun</option>@foreach(range((int) now()->format('Y'), 2020) as $year)<option value="{{ $year }}" @selected(($filters['year'] ?? null) == $year)>{{ $year }}</option>@endforeach</select></label><label>Kategori<select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>@endforeach</select></label><button class="button button-primary" type="submit">Terapkan filter</button><a class="filter-reset" href="{{ route('map') }}">Atur ulang</a></form>
    <div class="map-frame"><div id="lampung-map" role="application" aria-label="Peta interaktif kabupaten dan kota di Lampung"></div><div class="map-legend"><span class="map-legend-dot"></span><span>Wilayah representatif</span><span class="map-legend-label">{{ $hasData ? 'Jumlah rekaman publik' : 'Belum ada data terverifikasi' }}</span></div></div>
    <p class="map-disclaimer">Peta menggunakan titik representatif kabupaten/kota. Bukan batas administrasi, titik inspeksi, atau indikator risiko. OSM © OpenStreetMap contributors.</p>
    <div class="map-region-list"><div class="section-heading"><div><div class="eyebrow">WILAYAH TERSEDIA</div><h2>Data per kabupaten/kota.</h2></div></div><div class="region-grid">
        @foreach($regions as $region)<article class="region-card"><span>{{ $region->type === 'kota' ? 'KOTA' : 'KABUPATEN' }}</span><b>{{ $region->name }}</b><small>{{ ($regionValues[$region->id] ?? 0) > 0 ? number_format($regionValues[$region->id]).' rekaman data' : 'Belum ada data pada filter ini' }}</small></article>@endforeach
    </div></div>
</div></section>
@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
<script>
    const mapPoints = {{ \Illuminate\Support\Js::from($regions->map(fn ($region) => ['name' => $region->name, 'type' => $region->type, 'lat' => (float) $region->latitude, 'lng' => (float) $region->longitude, 'count' => (int) ($regionValues[$region->id] ?? 0)])) }};
    const mapElement = document.getElementById('lampung-map');
    if (window.L && mapElement) {
        const map = L.map(mapElement, { scrollWheelZoom: false }).setView([-4.9, 105.0], 7);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { maxZoom: 18, attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors' }).addTo(map);
        mapPoints.forEach((point) => {
            const marker = L.circleMarker([point.lat, point.lng], { radius: 8, color: '#fff', weight: 3, fillColor: '#238c83', fillOpacity: .95 }).addTo(map);
            const popup = document.createElement('div');
            const title = document.createElement('strong');
            const info = document.createElement('p');
            title.textContent = point.name;
            info.textContent = point.count > 0 ? `${point.count} rekaman publik pada filter ini` : 'Belum ada data terverifikasi untuk filter ini.';
            popup.append(title, info);
            marker.bindPopup(popup);
        });
    }
</script>
@endpush
@endsection
