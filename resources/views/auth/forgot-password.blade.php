@extends('layouts.app')

@section('title', __('app.reset_password') . ' — SkillUp')

@section('content')
<div class="container" style="padding:40px 20px;max-width:480px;">
    <div class="card">
        <h1 style="font-size:1.65rem;margin-bottom:6px;">{{ __('app.reset_password') }}</h1>
        <p style="color:var(--text-muted);font-size:0.9rem;margin-bottom:20px;">Masukkan email akun siswa terdaftar beserta kata sandi baru.</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form method="POST" action="{{ route('password.reset') }}">
            @csrf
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
            <button type="submit" class="btn-primary" style="width:100%;">{{ __('app.reset_password') }}</button>
        </form>
    </div>
</div>
@endsection
