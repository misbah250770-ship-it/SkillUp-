@extends('layouts.app')

@section('title', '404 — SkillUp')

@section('content')
<div class="container" style="padding:72px 20px;text-align:center;max-width:560px;">
    <div class="card" style="padding:48px 28px;">
        <div class="font-heading gradient-text" style="font-size:4.5rem;font-weight:800;line-height:1;">404</div>
        <h1 style="font-size:1.5rem;margin:12px 0 8px;">{{ app()->getLocale() === 'en' ? 'Page Not Found' : 'Halaman Tidak Ditemukan' }}</h1>
        <p style="color:var(--text-muted);margin-bottom:24px;">{{ app()->getLocale() === 'en' ? 'The page you are looking for might have been moved or removed.' : 'Halaman yang kamu cari mungkin sudah dipindahkan atau tidak tersedia.' }}</p>
        <a href="{{ route('home') }}" class="btn-primary">{{ __('app.home') }}</a>
    </div>
</div>
@endsection
