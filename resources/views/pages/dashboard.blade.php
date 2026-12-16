@extends('layouts.app')

@section('title', 'Dashboard Data Publik')
@section('content')
<section class="page-hero page-hero-data"><div class="container"><div class="eyebrow">DATA TERBUKA • LAMPUNG</div><h1>Gambaran kesehatan,<br><em>dibaca bersama.</em></h1><p>Jelajahi indikator yang dipublikasikan bersama sumber, definisi, periode, dan status verifikasinya.</p></div></section>
<section class="section dashboard-section"><div class="container">
    @if($hasSimulation)<div class="notice notice-simulation"><b>DATA SIMULASI</b><span>Sebagian angka pada filter ini hanya data sintetis untuk demonstrasi. Nilai tersebut bukan hasil pengawasan nyata.</span></div>@endif
    <form class="filter-panel" method="GET" action="{{ route('dashboard') }}">
        <label>Tahun<select name="year"><option value="">Semua tahun</option>@foreach(range((int) now()->format('Y'), 2020) as $year)<option value="{{ $year }}" @selected(($filters['year'] ?? null) == $year)>{{ $year }}</option>@endforeach</select></label>
        <label>Kabupaten / kota<select name="region"><option value="">Semua wilayah</option>@foreach($regions as $region)<option value="{{ $region->id }}" @selected(($filters['region'] ?? null) == $region->id)>{{ $region->name }}</option>@endforeach</select></label>
        <label>Kategori<select name="category"><option value="">Semua kategori</option>@foreach($categories as $category)<option value="{{ $category->id }}" @selected(($filters['category'] ?? null) == $category->id)>{{ $category->name }}</option>@endforeach</select></label>
        <label>Indikator<select name="indicator"><option value="">Indikator pertama tersedia</option>@foreach($indicators as $indicator)<option value="{{ $indicator->id }}" @selected(($filters['indicator'] ?? null) == $indicator->id)>{{ $indicator->name }}</option>@endforeach</select></label>
        <button class="button button-primary filter-submit" type="submit">Terapkan filter</button>
        <a class="filter-reset" href="{{ route('dashboard') }}">Atur ulang</a>
    </form>

    <div class="summary-grid"><article class="summary-card"><span>REKAMAN TERPILIH</span><strong>{{ number_format($summary['observations']) }}</strong><small>sesuai filter & status publik</small></article><article class="summary-card"><span>WILAYAH TERCAKUP</span><strong>{{ number_format($summary['regions']) }}</strong><small>dari wilayah dengan data</small></article><article class="summary-card"><span>SUMBER DATA</span><strong>{{ number_format($summary['sources']) }}</strong><small>terkait pada rekaman terpilih</small></article><article class="summary-card summary-card-soft"><span>STATUS DATA</span><strong>{{ $summary['observations'] ? 'Terbuka' : '—' }}</strong><small>{{ $summary['observations'] ? 'detail tersedia di tabel' : 'belum tersedia untuk filter' }}</small></article></div>

    @unless($poisoningDataAvailable)<div class="notice notice-caution"><span class="notice-icon">i</span><div><b>Tren keracunan pangan belum tersedia.</b><p>Belum ada indikator kejadian dengan data terverifikasi dari sumber yang diperiksa. Kekosongan data tidak berarti tidak ada kejadian.</p></div></div>@endunless
    <div class="chart-panel"><div class="chart-heading"><div><span class="eyebrow">TREN TAHUNAN</span><h2>{{ $selectedIndicator?->name ?? 'Belum ada indikator publik' }}</h2><p>{{ $selectedIndicator?->unit ? 'Satuan: '.$selectedIndicator->unit : 'Publikasikan data terverifikasi untuk menampilkan tren.' }}</p></div><span class="chart-period">{{ $chartLabels->count() ? $chartLabels->first().' — '.$chartLabels->last() : 'Belum tersedia' }}</span></div>
        @if($chartLabels->isNotEmpty())<div class="chart-wrap"><canvas id="indicator-chart" aria-label="Grafik tren indikator per tahun" role="img"></canvas></div>@else<div class="chart-empty"><span>▥</span><b>Belum ada data untuk filter ini</b><p>Nilai indikator yang terverifikasi akan muncul di sini saat tersedia.</p></div>@endif
        <div class="chart-footnote">Agregasi mengikuti definisi indikator. Data simulasi ditandai terpisah dan tidak menggambarkan kondisi nyata.</div>
    </div>

    <div class="table-heading"><div><span class="eyebrow">RINCIAN DATA</span><h2>Nilai, sumber, dan definisi.</h2></div><a class="button button-outline" href="{{ route('dashboard.export', request()->query()) }}">Unduh CSV <span>↓</span></a></div>
    <div class="table-scroll"><table class="data-table"><thead><tr><th>Periode</th><th>Wilayah</th><th>Indikator</th><th>Nilai</th><th>Sumber</th><th>Status</th></tr></thead><tbody>
        @forelse($values as $row)
            <tr><td>{{ $row->period_start->format('Y') }}<small>{{ $row->period_start->format('d M Y') }} – {{ $row->period_end->format('d M Y') }}</small></td><td>{{ $row->region->name }}</td><td>{{ $row->indicator->name }}<small>{{ $row->definition }}</small></td><td><b>{{ rtrim(rtrim(number_format((float) $row->value, 2, ',', '.'), '0'), ',') }}</b> {{ $row->unit }}</td><td><a href="{{ $row->source->url }}" target="_blank" rel="noopener noreferrer">{{ $row->source->name }} ↗</a></td><td><span class="status-pill {{ $row->verification_status === 'simulated' ? 'status-simulated' : 'status-verified' }}">{{ $row->verification_status === 'simulated' ? 'DATA SIMULASI' : 'Terverifikasi' }}</span></td></tr>
        @empty
            <tr><td colspan="6" class="table-empty">Belum ada nilai terverifikasi untuk kombinasi filter ini. Data kosong tidak diartikan sebagai nol.</td></tr>
        @endforelse
    </tbody></table></div>
    <div class="pagination-wrap">{{ $values->links() }}</div>
    <p class="data-note"><b>Catatan:</b> data yang belum terverifikasi tidak ditampilkan. Sumber resmi tetap menjadi rujukan utama.</p>
</div></section>
@if($chartLabels->isNotEmpty())
    @push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.7/dist/chart.umd.min.js" crossorigin="anonymous"></script>
    <script>
        const chartNode = document.getElementById('indicator-chart');
        if (window.Chart && chartNode) {
            new Chart(chartNode, {
                type: 'line',
                data: {
                    labels: {{ \Illuminate\Support\Js::from($chartLabels) }},
                    datasets: [{ label: {{ \Illuminate\Support\Js::from($selectedIndicator?->unit ?? 'Nilai') }}, data: {{ \Illuminate\Support\Js::from($chartValues) }}, borderColor: '#238c83', backgroundColor: 'rgba(35, 140, 131, .12)', borderWidth: 3, fill: true, tension: .36, pointRadius: 5, pointBackgroundColor: '#fff', pointBorderColor: '#238c83', pointBorderWidth: 2 }]
                },
                options: { maintainAspectRatio: false, plugins: { legend: { display: false }, tooltip: { backgroundColor: '#142d4e', padding: 12 } }, scales: { y: { beginAtZero: true, grid: { color: '#edf2f0' }, ticks: { color: '#77878a' } }, x: { grid: { display: false }, ticks: { color: '#77878a' } } } }
            });
        }
    </script>
    @endpush
@endif
@endsection
