@extends('layouts.app')

@section('title', __('app.contact') . ' — SkillUp')

@section('content')
<div class="container" style="padding:36px 20px;max-width:640px;">
    <div class="card" style="padding:32px;">
        <h1 style="font-size:1.9rem;margin-bottom:8px;">{{ __('app.contact') }}</h1>
        <p style="color:var(--text-muted);margin-bottom:22px;">{{ app()->getLocale() === 'en' ? 'Have feedback or questions? Send us a message directly.' : 'Punya pertanyaan atau saran untuk SkillUp? Kirim pesan langsung melalui formulir ini.' }}</p>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('contact.store') }}" method="POST">
            @csrf
            <div class="form-group">
                <label class="form-label" for="c_name">{{ __('app.full_name') }}</label>
                <input id="c_name" type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="c_email">{{ __('app.email') }}</label>
                <input id="c_email" type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="c_subject">Subjek / Subject</label>
                <input id="c_subject" type="text" name="subject" value="{{ old('subject') }}" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label" for="c_message">Pesan / Message</label>
                <textarea id="c_message" name="message" rows="4" class="form-control" required>{{ old('message') }}</textarea>
            </div>
            <button type="submit" class="btn-primary">{{ __('app.send_message') }}</button>
        </form>
    </div>
</div>
@endsection
