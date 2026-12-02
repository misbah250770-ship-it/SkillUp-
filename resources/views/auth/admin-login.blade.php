@extends('layouts.app')

@section('title', __('app.admin_login_title') . ' — SkillUp')

@section('content')
<div class="container" style="padding:40px 20px;max-width:480px;">
    <div class="card">
        <span class="badge badge-primary" style="margin-bottom:10px;">Admin Portal</span>
        <h1 style="font-size:1.65rem;margin-bottom:6px;">{{ __('app.admin_login_title') }}</h1>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:20px;">{{ __('app.admin_login_subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('admin.login.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="admin_email">{{ __('app.email') }}</label>
                <input id="admin_email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="admin_password">{{ __('app.password') }}</label>
                <input id="admin_password" type="password" name="password" class="form-control" required>
            </div>
            <button type="submit" class="btn-primary" style="width:100%;">{{ __('app.login') }}</button>
        </form>

        <div style="margin-top:18px;padding:14px;border-radius:14px;background:var(--surface-soft);font-size:0.84rem;">
            <strong style="color:var(--primary);display:block;margin-bottom:6px;">Demo Admin:</strong>
            <code>admin@skillup.test</code> / <code>Admin12345</code><br>
            <button type="button" class="btn-secondary btn-sm" style="margin-top:10px;" onclick="document.getElementById('admin_email').value='admin@skillup.test';document.getElementById('admin_password').value='Admin12345';">{{ __('app.quick_fill_admin') }}</button>
        </div>
    </div>
</div>
@endsection
