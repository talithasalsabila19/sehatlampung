<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#142d4e">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <title>@yield('title', 'Admin') — SEHAT LAMPUNG</title>
    <link rel="preconnect" href="https://fonts.googleapis.com"><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<div class="admin-shell">
    <aside class="admin-sidebar">
        <a class="brand" href="{{ route('admin.dashboard') }}"><span class="brand-mark">S</span><span>SEHAT<span class="brand-light"> LAMPUNG</span><small>ADMINISTRATION</small></span></a>
        <div class="admin-nav-label">Workspace</div>
        <nav class="admin-nav" aria-label="Navigasi admin">
            <a @class(['active' => request()->routeIs('admin.dashboard')]) href="{{ route('admin.dashboard') }}">◫ &nbsp; Ringkasan</a>
            <a @class(['active' => request()->is('admin/resources/articles*')]) href="{{ route('admin.resources.index', 'articles') }}">▤ &nbsp; Artikel</a>
            <a @class(['active' => request()->is('admin/resources/categories*')]) href="{{ route('admin.resources.index', 'categories') }}">◇ &nbsp; Kategori</a>
            <a @class(['active' => request()->is('admin/resources/datasets*')]) href="{{ route('admin.resources.index', 'datasets') }}">▥ &nbsp; Dataset</a>
            <a @class(['active' => request()->is('admin/resources/indicators*')]) href="{{ route('admin.resources.index', 'indicators') }}">⌁ &nbsp; Indikator</a>
            <a @class(['active' => request()->is('admin/imports*')]) href="{{ route('admin.imports.index') }}">⇧ &nbsp; Impor CSV</a>
            <a @class(['active' => request()->is('admin/resources/regions*')]) href="{{ route('admin.resources.index', 'regions') }}">⌖ &nbsp; Wilayah</a>
            <a @class(['active' => request()->is('admin/resources/sources*')]) href="{{ route('admin.resources.index', 'sources') }}">↗ &nbsp; Sumber data</a>
            <a @class(['active' => request()->is('admin/resources/feedbacks*')]) href="{{ route('admin.resources.index', 'feedbacks') }}">✉ &nbsp; Masukan situs</a>
            <a @class(['active' => request()->is('admin/resources/admins*')]) href="{{ route('admin.resources.index', 'admins') }}">♙ &nbsp; Admin</a>
        </nav>
        <div class="admin-sidebar-bottom"><b>{{ auth()->user()->name }}</b>{{ auth()->user()->email }}<form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar dari admin →</button></form></div>
    </aside>
    <main class="admin-main">
        <div class="admin-topbar"><div><span class="eyebrow">SEHAT LAMPUNG / ADMIN</span></div><a href="{{ route('home') }}" target="_blank" rel="noopener noreferrer">Lihat situs publik ↗</a></div>
        @if(session('success'))<div class="admin-flash" role="status">{{ session('success') }}</div>@endif
        @if(session('error'))<div class="admin-flash error" role="alert">{{ session('error') }}</div>@endif
        @if($errors->has('resource'))<div class="admin-flash error" role="alert">{{ $errors->first('resource') }}</div>@endif
        @yield('content')
    </main>
</div>
</body>
</html>
