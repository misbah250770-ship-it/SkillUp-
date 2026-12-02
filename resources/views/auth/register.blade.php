@extends('layouts.app')

@section('title', __('app.register_title') . ' — SkillUp')

@section('content')
<div class="container" style="padding:40px 20px;max-width:480px;">
    <div class="card">
        <h1 style="font-size:1.7rem;margin-bottom:6px;">{{ __('app.register_title') }}</h1>
        <p style="color:var(--text-muted);font-size:0.92rem;margin-bottom:22px;">{{ __('app.register_subtitle') }}</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('register.post') }}">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">{{ __('app.full_name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name') }}" class="form-control" required autofocus>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">{{ __('app.email') }}</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">{{ __('app.password') }}</label>
                <input id="password" type="password" name="password" class="form-control" required minlength="8">
            </div>

            <div class="form-group">
                <label class="form-label" for="password_confirmation">{{ __('app.password_confirm') }}</label>
                <input id="password_confirmation" type="password" name="password_confirmation" class="form-control" required minlength="8">
            </div>

            <button type="submit" class="btn-primary" style="width:100%;">{{ __('app.register') }}</button>
        </form>

        <p style="text-align:center;margin:18px 0 0;font-size:0.88rem;color:var(--text-muted);">
            <a href="{{ route('login') }}" style="color:var(--primary);font-weight:600;">{{ __('app.login') }}</a>
        </p>
    </div>
</div>
@endsection
