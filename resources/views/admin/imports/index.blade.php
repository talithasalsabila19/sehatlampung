@extends('layouts.admin')

@section('title', 'Impor CSV')
@section('content')
<h1 class="admin-title">Impor dataset dari CSV.</h1><p class="admin-subtitle">Unggah nilai indikator beserta sumber, periode, wilayah, satuan, definisi, dan status verifikasinya.</p>
<div class="admin-import-grid">
    <form class="resource-form admin-import-form" method="POST" action="{{ route('admin.imports.store') }}" enctype="multipart/form-data">@csrf
        <h2>Unggah berkas data</h2>
        <label>Dataset tujuan<select name="dataset_id" required><option value="">Pilih dataset</option>@foreach($datasets as $dataset)<option value="{{ $dataset->id }}">{{ $dataset->title }}{{ $dataset->is_simulated ? ' — DATA SIMULASI' : '' }}</option>@endforeach</select></label>@error('dataset_id')<small class="field-error">{{ $message }}</small>@enderror
        <label>File CSV<input type="file" name="file" accept=".csv,text/csv" required></label>@error('file')<small class="field-error">{{ $message }}</small>@enderror
        <small>Maksimal 10 MB dan 10.000 baris. Format wajib menggunakan header persis sesuai template.</small>
        <a class="template-link" href="{{ asset('templates/indicator-import-template.csv') }}" download>Unduh template CSV →</a>
        <button class="button button-primary" type="submit">Validasi & impor <span>↑</span></button>
    </form>
    <section class="admin-panel"><h2>Format kolom wajib</h2><p class="admin-subtitle">Setiap baris harus berisi kode indikator dari dataset, slug wilayah, ID sumber data, rentang periode, nilai numerik, satuan, definisi, dan status <code>verified</code> atau <code>unverified</code>.</p><div class="table-scroll"><table class="admin-table"><thead><tr><th>Field</th><th>Contoh format</th></tr></thead><tbody>
        <tr><td>indicator_code</td><td>Kode indikator dataset</td></tr><tr><td>region_slug</td><td>bandar-lampung</td></tr><tr><td>source_id</td><td>ID dari pengelolaan sumber data</td></tr><tr><td>period_start / period_end</td><td>YYYY-MM-DD</td></tr><tr><td>value / unit</td><td>Angka / satuan yang didefinisikan</td></tr><tr><td>definition</td><td>Definisi khusus nilai tersebut</td></tr><tr><td>verification_status</td><td>verified atau unverified</td></tr>
    </tbody></table></div></section>
</div>
<section class="admin-panel"><h2>Riwayat impor</h2><div class="table-scroll"><table class="admin-table"><thead><tr><th>Nama file</th><th>Dataset</th><th>Pengguna</th><th>Status</th><th>Baris</th><th>Waktu</th><th>Rincian</th></tr></thead><tbody>
@forelse($imports as $import)<tr><td>{{ $import->filename }}</td><td>{{ $import->dataset?->title ?? 'Dataset dihapus' }}</td><td>{{ $import->user?->name ?? '—' }}</td><td>{{ $import->status }}</td><td>{{ $import->rows_imported }} berhasil · {{ $import->rows_failed }} gagal</td><td>{{ $import->created_at->format('d M Y H:i') }}</td><td>@if($import->errors)<details><summary>Lihat {{ count($import->errors) }} catatan</summary><ul class="import-errors">@foreach($import->errors as $error)<li>{{ $error }}</li>@endforeach</ul></details>@else—@endif</td></tr>@empty<tr><td colspan="7">Belum ada riwayat impor.</td></tr>@endforelse
</tbody></table></div><div class="pagination-wrap">{{ $imports->links() }}</div></section>
@endsection
