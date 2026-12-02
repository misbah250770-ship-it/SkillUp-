@extends('layouts.app')

@section('title', __('app.profile') . ' — SkillUp')

@section('content')
<div class="container" style="padding:32px 20px;max-width:640px;">
    <div class="card" style="padding:32px;">
        <div style="display:flex;align-items:center;gap:16px;margin-bottom:24px;">
            <x-avatar :user="$user" :size="68" />
            <div>
                <h1 style="font-size:1.6rem;margin-bottom:4px;">{{ $user->name }}</h1>
                <span style="color:var(--text-muted);font-size:0.9rem;">{{ $user->email }}</span>
            </div>
        </div>

        @if($errors->any())
            <div class="alert alert-error">{{ $errors->first() }}</div>
        @endif

        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-group">
                <label class="form-label" for="name">{{ __('app.full_name') }}</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required>
            </div>

            <div class="form-group">
                <label class="form-label" for="bio">Bio</label>
                <textarea id="bio" name="bio" rows="3" class="form-control">{{ old('bio', $user->bio) }}</textarea>
            </div>

            <div class="form-group">
                <label class="form-label">Pilih Avatar Preset</label>
                <div style="display:flex;gap:10px;flex-wrap:wrap;">
                    @foreach(['avatar-1' => '#6D5DF6', 'avatar-2' => '#10B981', 'avatar-3' => '#EC4899', 'avatar-4' => '#F59E0B', 'avatar-5' => '#3B82F6'] as $key => $hex)
                        <label style="cursor:pointer;display:flex;align-items:center;gap:6px;padding:6px 12px;border-radius:9999px;border:1.5px solid var(--border);">
                            <input type="radio" name="avatar_preset" value="{{ $key }}" @checked($user->avatar === $key)>
                            <span style="width:18px;height:18px;border-radius:9999px;background:{{ $hex }};display:inline-block;"></span>
                        </label>
                    @endforeach
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="avatar_file">Atau Unggah Foto Avatar (maks. 512KB)</label>
                <input id="avatar_file" type="file" name="avatar_file" accept="image/*" class="form-control">
            </div>

            <div style="display:flex;gap:10px;">
                <button type="submit" class="btn-primary">{{ __('app.save') }}</button>
                <a href="{{ route('dashboard') }}" class="btn-secondary">{{ __('app.back') }}</a>
            </div>
        </form>
    </div>
</div>
@endsection
