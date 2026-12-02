@extends('layouts.app')

@section('title', __('app.login_title') . ' — SkillUp')

@section('content')
<div class="container" style="padding:40px 20px;max-width:480px;">
    <div class="card">
        <h1 style="font-size:1.7rem;margin-bottom:6px;">{{ __('app.login_title') }}</h1>
        <p style="color:var(--text-muted);font-size:0.92rem;margin-bottom:22px;">{{ __('app.login_subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="email">{{ __('app.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">{{ __('app.password') }}</label>
                <input id="password" type="password" name="password" class="form-control" required>
            </div>

            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:18px;font-size:0.86rem;">
                <label style="display:flex;align-items:center;gap:6px;cursor:pointer;">
                    <input type="checkbox" name="remember"> {{ __('app.remember_me') }}
                </label>
                <a href="{{ route('password.request') }}" style="color:var(--primary);font-weight:600;">{{ __('app.forgot_password') }}</a>
            </div>

            <button type="submit" class="btn-primary" style="width:100%;">{{ __('app.login') }}</button>
        </form>

        <div style="margin-top:20px;padding:16px;border-radius:16px;background:var(--surface-soft);border:1px solid var(--border);font-size:0.84rem;">
            <strong style="display:block;margin-bottom:8px;color:var(--primary);">{{ __('app.demo_box_title') }}</strong>
            <div style="margin-bottom:6px;">Siswa: <code>siswa@skillup.test</code> / <code>Siswa12345</code></div>
            <div style="margin-bottom:12px;">Admin: <code>admin@skillup.test</code> / <code>Admin12345</code></div>
            <div style="display:flex;gap:8px;flex-wrap:wrap;">
                <button type="button" class="btn-secondary btn-sm" onclick="document.getElementById('email').value='siswa@skillup.test';document.getElementById('password').value='Siswa12345';">{{ __('app.quick_fill_student') }}</button>
                <button type="button" class="btn-secondary btn-sm" onclick="document.getElementById('email').value='admin@skillup.test';document.getElementById('password').value='Admin12345';">{{ __('app.quick_fill_admin') }}</button>
            </div>
        </div>

        <p style="text-align:center;margin:18px 0 0;font-size:0.88rem;color:var(--text-muted);">
            <a href="{{ route('register') }}" style="color:var(--primary);font-weight:600;">{{ __('app.register') }}</a> &bull;
            <a href="{{ route('admin.login') }}" style="color:var(--primary);font-weight:600;">{{ __('app.admin_panel') }}</a>
        </p>
    </div>
</div>
@endsection
