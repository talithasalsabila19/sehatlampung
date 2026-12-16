@extends('layouts.admin')

@section('title', ($record ? 'Edit ' : 'Tambah ').$definition['title'])
@section('content')
<h1 class="admin-title">{{ $record ? 'Edit' : 'Tambah' }} {{ $definition['title'] }}</h1><p class="admin-subtitle">Lengkapi kolom yang diperlukan. Perubahan langsung tersimpan pada basis data.</p>
@if($errors->any())<div class="admin-flash error" role="alert">{{ $errors->first() }}</div>@endif
<form class="resource-form" method="POST" action="{{ $record ? route('admin.resources.update', [$resource, $record->getKey()]) : route('admin.resources.store', $resource) }}">
    @csrf @if($record)@method('PUT')@endif
    @foreach($definition['fields'] as $name => $field)
        @php
            $currentValue = old($name, $record?->getAttribute($name));
            if ($currentValue instanceof \DateTimeInterface) {
                $currentValue = $currentValue->format($field['type'] === 'datetime-local' ? 'Y-m-d\TH:i' : 'Y-m-d');
            }
            if ($name === 'password') {
                $currentValue = '';
            }
            $isRequired = str_contains($field['rules'], 'required') && ! ($resource === 'admins' && $record && $name === 'password');
            $fieldOptions = $field['options'] ?? ($options[$name] ?? []);
        @endphp
        @if($field['type'] === 'boolean')
            <label class="checkbox-row"><input type="checkbox" name="{{ $name }}" value="1" @checked((bool) $currentValue)> {{ $field['label'] }}</label>
        @elseif($field['type'] === 'textarea')
            <label>{{ $field['label'] }}<textarea name="{{ $name }}" @required($isRequired)>{{ $currentValue }}</textarea></label>
        @elseif($field['type'] === 'select')
            <label>{{ $field['label'] }}<select name="{{ $name }}" @required($isRequired)><option value="">Pilih...</option>@foreach($fieldOptions as $key => $label)<option value="{{ $key }}" @selected((string) $currentValue === (string) $key)>{{ $label }}</option>@endforeach</select></label>
        @else
            <label>{{ $field['label'] }}<input type="{{ $field['type'] }}" name="{{ $name }}" value="{{ $currentValue }}" @required($isRequired) @if($field['type'] === 'password')autocomplete="new-password" @endif></label>
        @endif
        @error($name)<small class="field-error">{{ $message }}</small>@enderror
    @endforeach
    @if($resource === 'admins' && $record)<small>Kosongkan password untuk mempertahankan password yang sedang digunakan.</small>@endif
    <div class="form-actions"><button class="button button-primary" type="submit">Simpan perubahan <span>→</span></button><a class="button button-outline" href="{{ route('admin.resources.index', $resource) }}">Batal</a></div>
</form>
@endsection
