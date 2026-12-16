@extends('layouts.app')

@section('title', 'Masuk Admin')
@section('content')
<section class="auth-shell"><div class="auth-card">
    <a class="brand" href="{{ route('home') }}"><span class="brand-mark">S</span><span>SEHAT<span class="brand-light"> LAMPUNG</span><small>ADMINISTRATION</small></span></a>
    <h1>Masuk ke panel.</h1><p>Gunakan akun pengelola yang telah dibuat untuk situs ini.</p>
    @if($errors->any())<div class="auth-error" role="alert">{{ $errors->first() }}</div>@endif
    <form class="stack-form" method="POST" action="{{ route('login.store') }}">@csrf
        <label>Email<input type="email" name="email" value="{{ old('email') }}" required autocomplete="username" autofocus></label>
        <label>Password<input type="password" name="password" required autocomplete="current-password"></label>
        <label class="checkbox-row"><input type="checkbox" name="remember" value="1"> Ingat sesi ini</label>
        <button class="button button-primary" type="submit">Masuk <span>→</span></button>
    </form>
    <small class="independent-note">Akses admin hanya diberikan kepada akun dengan hak admin.</small>
</div></section>
@endsection
