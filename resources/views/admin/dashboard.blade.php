@extends('layouts.admin')

@section('title', 'Ringkasan Admin')
@section('content')
<h1 class="admin-title">Selamat datang, {{ auth()->user()->name }}.</h1>
<p class="admin-subtitle">Ringkasan konten, dataset, dan aktivitas terbaru di platform.</p>
<div class="admin-cards"><div class="admin-card"><span>ARTIKEL</span><strong>{{ number_format($counts['articles']) }}</strong></div><div class="admin-card"><span>DATASET</span><strong>{{ number_format($counts['datasets']) }}</strong></div><div class="admin-card"><span>NILAI INDIKATOR</span><strong>{{ number_format($counts['values']) }}</strong></div><div class="admin-card"><span>WILAYAH</span><strong>{{ number_format($counts['regions']) }}</strong></div><div class="admin-card"><span>MASUKAN BARU</span><strong>{{ number_format($counts['feedbacks']) }}</strong></div></div>
<section class="admin-panel"><h2>Kelola platform</h2><div class="admin-link-grid"><a href="{{ route('admin.resources.index', 'articles') }}">Artikel & edukasi →</a><a href="{{ route('admin.resources.index', 'categories') }}">Kategori →</a><a href="{{ route('admin.resources.index', 'datasets') }}">Dataset →</a><a href="{{ route('admin.resources.index', 'indicators') }}">Indikator →</a><a href="{{ route('admin.imports.index') }}">Impor CSV →</a><a href="{{ route('admin.resources.index', 'regions') }}">Kabupaten / kota →</a><a href="{{ route('admin.resources.index', 'sources') }}">Sumber data →</a><a href="{{ route('admin.resources.index', 'admins') }}">Admin →</a></div></section>
<section class="admin-panel"><h2>Riwayat impor terbaru</h2><div class="table-scroll"><table class="admin-table"><thead><tr><th>Berkas</th><th>Dataset</th><th>Pengelola</th><th>Hasil</th><th>Waktu</th></tr></thead><tbody>
@forelse($imports as $import)<tr><td>{{ $import->filename }}</td><td>{{ $import->dataset?->title ?? 'Dataset dihapus' }}</td><td>{{ $import->user?->name ?? '—' }}</td><td>{{ $import->rows_imported }} / {{ $import->rows_total }} ({{ $import->status }})</td><td>{{ $import->created_at->format('d M Y H:i') }}</td></tr>@empty<tr><td colspan="5">Belum ada impor.</td></tr>@endforelse
</tbody></table></div><a class="text-link" href="{{ route('admin.imports.index') }}">Buka seluruh riwayat →</a></section>
<section class="admin-panel"><h2>Masukan website terbaru</h2><div class="table-scroll"><table class="admin-table"><thead><tr><th>Subjek</th><th>Pengirim</th><th>Status</th><th>Diterima</th><th></th></tr></thead><tbody>
@forelse($feedbacks as $feedback)<tr><td>{{ $feedback->subject }}</td><td>{{ $feedback->name ?: 'Anonim' }}</td><td>{{ $feedback->status }}</td><td>{{ $feedback->created_at->format('d M Y') }}</td><td><a href="{{ route('admin.resources.edit', ['feedbacks', $feedback->id]) }}">Tinjau →</a></td></tr>@empty<tr><td colspan="5">Belum ada masukan.</td></tr>@endforelse
</tbody></table></div></section>
@endsection
