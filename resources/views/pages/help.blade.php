@extends('layouts.app')

@section('title', 'Lapor & Bantuan')
@section('content')
<section class="page-hero page-hero-help"><div class="container"><div class="eyebrow">SALURAN PENGADUAN</div><h1>Butuh bantuan?<br><em>Gunakan kanal tepat.</em></h1><p>Untuk pengaduan produk atau layanan pengawasan, hubungi lembaga berwenang secara langsung.</p></div></section>
<section class="section help-section"><div class="container help-grid">
    <div><div class="eyebrow">KANAL RESMI</div><h2>Pengaduan untuk BPOM.</h2><p>SEHAT LAMPUNG bukan kanal pengaduan BPOM dan tidak meneruskan laporan kepada instansi. Gunakan tautan resmi berikut untuk meminta informasi atau menyampaikan pengaduan.</p>
        <a class="official-channel" href="https://lampung.pom.go.id/" target="_blank" rel="noopener noreferrer"><span class="channel-number">01</span><span><b>Balai Besar POM di Lampung</b><small>Informasi dan pengaduan di wilayah Lampung</small></span><i>↗</i></a>
        <a class="official-channel" href="https://wa.me/6282180806008" target="_blank" rel="noopener noreferrer"><span class="channel-number">02</span><span><b>WhatsApp layanan BBPOM Lampung</b><small>Kanal yang dicantumkan pada portal resmi balai</small></span><i>↗</i></a>
        <a class="official-channel" href="https://www.pom.go.id/" target="_blank" rel="noopener noreferrer"><span class="channel-number">03</span><span><b>Situs Badan POM</b><small>Informasi layanan dan kanal resmi BPOM</small></span><i>↗</i></a>
        <a class="official-channel" href="https://www.lapor.go.id/" target="_blank" rel="noopener noreferrer"><span class="channel-number">04</span><span><b>SP4N-LAPOR!</b><small>Sistem pengelolaan pengaduan pelayanan publik</small></span><i>↗</i></a>
    </div>
    <div class="feedback-panel"><span class="independent-badge">LAYANAN WEBSITE INDEPENDEN</span><h2>Kirim masukan tentang situs.</h2><p>Formulir ini hanya untuk saran teknis atau konten SEHAT LAMPUNG, bukan laporan keamanan produk.</p>
        <form method="POST" action="{{ route('feedback.store') }}" class="stack-form">@csrf
            <label>Nama (opsional)<input name="name" value="{{ old('name') }}" maxlength="120"></label>@error('name')<small class="field-error">{{ $message }}</small>@enderror
            <label>Email (opsional)<input type="email" name="email" value="{{ old('email') }}" maxlength="254"></label>@error('email')<small class="field-error">{{ $message }}</small>@enderror
            <label>Subjek<input name="subject" value="{{ old('subject') }}" required maxlength="180"></label>@error('subject')<small class="field-error">{{ $message }}</small>@enderror
            <label>Pesan<textarea name="message" rows="4" required minlength="10" maxlength="5000">{{ old('message') }}</textarea></label>@error('message')<small class="field-error">{{ $message }}</small>@enderror
            <button type="submit" class="button button-primary">Kirim masukan <span>→</span></button>
            <small>Data tersimpan di sistem website ini dan tidak disampaikan kepada BPOM.</small>
        </form>
    </div>
</div></section>
@endsection
