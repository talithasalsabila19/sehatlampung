@extends('layouts.admin')

@section('title', $definition['title'])
@section('content')
<h1 class="admin-title">{{ $definition['title'] }}</h1><p class="admin-subtitle">Cari, tinjau, dan kelola {{ strtolower($definition['title']) }}.</p>
@if($errors->any())<div class="admin-flash error" role="alert">{{ $errors->first() }}</div>@endif
<div class="admin-toolbar"><form class="admin-search" method="GET" action="{{ route('admin.resources.index', $resource) }}"><input name="q" value="{{ request('q') }}" placeholder="Cari {{ strtolower($definition['title']) }}..." aria-label="Cari"><button class="button button-outline" type="submit">Cari</button></form><a class="button button-primary" href="{{ route('admin.resources.create', $resource) }}">Tambah {{ strtolower($definition['title']) }} <span>+</span></a></div>
<div class="table-scroll"><table class="admin-table"><thead><tr>@foreach($definition['columns'] as $label)<th>{{ $label }}</th>@endforeach<th>Dibuat</th><th>Aksi</th></tr></thead><tbody>
@forelse($records as $record)
    <tr>
        @foreach($definition['columns'] as $column => $label)
            @php($cell = $record->getAttribute($column))
            <td>
                @if(is_bool($cell) || in_array($column, ['is_admin', 'is_simulated', 'is_active'], true))
                    {{ $cell ? ($column === 'is_simulated' ? 'DATA SIMULASI' : 'Ya') : 'Tidak' }}
                @elseif($cell instanceof \DateTimeInterface)
                    {{ $cell->format('d M Y') }}
                @else
                    {{ \Illuminate\Support\Str::limit((string) ($cell ?? '—'), 90) }}
                @endif
            </td>
        @endforeach
        <td>{{ $record->created_at?->format('d M Y') }}</td>
        <td><div class="admin-actions"><a href="{{ route('admin.resources.edit', [$resource, $record->getKey()]) }}">Edit</a><form method="POST" action="{{ route('admin.resources.destroy', [$resource, $record->getKey()]) }}" onsubmit="return confirm('Hapus data ini?')">@csrf @method('DELETE')<button type="submit">Hapus</button></form></div></td>
    </tr>
@empty<tr><td colspan="{{ count($definition['columns']) + 2 }}">Belum ada data. Tambahkan rekaman pertama untuk memulai.</td></tr>@endforelse
</tbody></table></div>
<div class="pagination-wrap">{{ $records->links() }}</div>
@endsection
