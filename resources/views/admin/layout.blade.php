@extends('layouts.app')

@section('title', __('app.admin_panel') . ' — SkillUp')

@section('content')
<div class="container" style="padding-top:28px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;">
        <div>
            <span class="badge badge-primary" style="margin-bottom:6px;">SkillUp Admin</span>
            <h1 style="font-size:1.7rem;margin:0;">@yield('admin_heading', __('app.admin_overview'))</h1>
        </div>
        <div style="display:flex;flex-wrap:wrap;gap:8px;">
            <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'btn-primary' : 'btn-secondary' }} btn-sm">Overview</a>
            <a href="{{ route('admin.courses.index') }}" class="{{ request()->routeIs('admin.courses.*') ? 'btn-primary' : 'btn-secondary' }} btn-sm">{{ __('app.courses') }}</a>
            <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'btn-primary' : 'btn-secondary' }} btn-sm">Kategori</a>
            <a href="{{ route('admin.users.index') }}" class="{{ request()->routeIs('admin.users.*') ? 'btn-primary' : 'btn-secondary' }} btn-sm">Pengguna</a>
            <a href="{{ route('admin.moderation.index') }}" class="{{ request()->routeIs('admin.moderation.*') ? 'btn-primary' : 'btn-secondary' }} btn-sm">Moderasi</a>
        </div>
    </div>

    @if($errors->any())
        <div class="alert alert-error">{{ $errors->first() }}</div>
    @endif

    @yield('admin_content')
</div>
@endsection
