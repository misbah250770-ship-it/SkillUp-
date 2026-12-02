@extends('layouts.app')

@section('title', __('app.weekly_leaderboard') . ' — SkillUp')

@section('content')
<div class="container" style="padding:32px 20px;max-width:860px;">
    <div style="margin-bottom:24px;">
        <h1 style="font-size:1.95rem;margin-bottom:6px;">{{ __('app.weekly_leaderboard') }}</h1>
        <p style="color:var(--text-muted);margin:0;">{{ app()->getLocale() === 'en' ? 'Top active learners ranked by XP and daily learning streaks.' : 'Peringkat pelajar paling aktif berdasarkan perolehan XP dan streak harian.' }}</p>
    </div>

    <div class="card">
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Pelajar</th>
                        <th>Level</th>
                        <th>Streak</th>
                        <th>XP</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($leaders as $idx => $leader)
                        <tr>
                            <td><strong>#{{ $idx + 1 }}</strong></td>
                            <td style="display:flex;align-items:center;gap:10px;">
                                <x-avatar :user="$leader" :size="34" />
                                <span>{{ $leader->name }}</span>
                            </td>
                            <td><span class="badge badge-primary">Lv. {{ $leader->level }}</span></td>
                            <td>{{ $leader->streak_days }} {{ __('app.days') }}</td>
                            <td><strong style="color:var(--mint);">{{ number_format($leader->xp) }} XP</strong></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
