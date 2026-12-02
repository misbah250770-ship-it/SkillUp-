@extends('layouts.app')

@section('title', __('app.dashboard') . ' — SkillUp')

@section('content')
<div class="container" style="padding-top:28px;">
    {{-- Header & Profile Banner --}}
    <div class="card" style="margin-bottom:24px;display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:18px;">
        <div style="display:flex;align-items:center;gap:16px;">
            <x-avatar :user="$user" :size="58" />
            <div>
                <h1 style="font-size:1.55rem;margin-bottom:4px;">{{ __('app.welcome_back', ['name' => $user->name]) }}</h1>
                <div style="display:flex;flex-wrap:wrap;gap:8px;align-items:center;">
                    <span class="badge badge-primary">{{ __('app.current_level', ['level' => $user->level]) }}</span>
                    <span class="badge badge-mint">{{ number_format($user->xp) }} XP</span>
                    <span class="badge badge-amber">&#128293; {{ $user->streak_days }} {{ __('app.days') }}</span>
                </div>
            </div>
        </div>
        <div style="display:flex;gap:10px;flex-wrap:wrap;">
            <a href="{{ route('profile') }}" class="btn-secondary btn-sm">{{ __('app.profile') }}</a>
            <a href="{{ route('courses.index') }}" class="btn-primary btn-sm">{{ __('app.catalog') }}</a>
        </div>
    </div>

    {{-- Stats --}}
    <div class="grid-4" style="margin-bottom:24px;">
        <div class="card">
            <div style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.enrolled_courses') }}</div>
            <div class="font-heading gradient-text" style="font-size:2rem;font-weight:800;">{{ $enrollments->count() }}</div>
        </div>
        <div class="card">
            <div style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.completed_courses') }}</div>
            <div class="font-heading" style="font-size:2rem;font-weight:800;color:var(--mint);">{{ $enrollments->where('progress_percent', '>=', 100)->count() }}</div>
        </div>
        <div class="card">
            <div style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.daily_streak') }}</div>
            <div class="font-heading" style="font-size:2rem;font-weight:800;color:#D97706;">{{ $user->streak_days }} {{ __('app.days') }}</div>
        </div>
        <div class="card">
            <div style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.my_certificates') }}</div>
            <div class="font-heading" style="font-size:2rem;font-weight:800;">{{ $user->certificates->count() }}</div>
        </div>
    </div>

    {{-- Continue Learning Banner --}}
    @if($continueEnrollment)
        <div class="card" style="background:var(--gradient);color:#fff;border:none;margin-bottom:28px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:18px;">
            <div>
                <div style="font-size:0.82rem;opacity:0.9;font-weight:600;">{{ __('app.continue_learning') }}</div>
                <h2 style="font-size:1.4rem;margin:4px 0 8px;color:#fff;">{{ $continueEnrollment->course->translated('title') }}</h2>
                <div style="font-size:0.9rem;opacity:0.92;">Progress: {{ $continueEnrollment->progress_percent }}%</div>
            </div>
            <a href="{{ route('learn.show', $continueEnrollment->course) }}" class="btn-secondary" style="background:#fff;color:#1B1B2F;border:none;">
                {{ __('app.continue_learning') }} &rarr;
            </a>
        </div>
    @endif

    <div style="display:grid;grid-template-columns:1.5fr 0.85fr;gap:24px;align-items:start;" class="dash-grid">
        <div>
            {{-- My Courses --}}
            <h2 style="font-size:1.3rem;margin-bottom:14px;">{{ __('app.my_courses') }}</h2>
            <div class="grid-2" style="margin-bottom:28px;">
                @forelse($enrollments as $enr)
                    <div class="card" style="display:flex;flex-direction:column;justify-content:space-between;">
                        <div>
                            <span class="badge badge-primary" style="margin-bottom:8px;">{{ $enr->course->category->translated('name') }}</span>
                            <h3 style="font-size:1.06rem;margin-bottom:10px;">{{ $enr->course->translated('title') }}</h3>
                            <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:6px;">
                                <span>Progres</span><strong>{{ $enr->progress_percent }}%</strong>
                            </div>
                            <div class="progress-track" style="margin-bottom:14px;">
                                <div class="progress-fill" style="width:{{ $enr->progress_percent }}%;"></div>
                            </div>
                        </div>
                        <div style="display:flex;gap:8px;flex-wrap:wrap;">
                            <a href="{{ route('learn.show', $enr->course) }}" class="btn-primary btn-sm">{{ __('app.continue_learning') }}</a>
                            @if($enr->progress_percent >= 100)
                                <a href="{{ route('certificate.show', $enr->course) }}" class="btn-secondary btn-sm">{{ __('app.claim_certificate') }}</a>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="card" style="grid-column:1/-1;">
                        <p style="color:var(--text-muted);margin:0 0 12px;">Belum ada kursus yang diikuti.</p>
                        <a href="{{ route('courses.index') }}" class="btn-primary btn-sm">{{ __('app.catalog') }}</a>
                    </div>
                @endforelse
            </div>

            {{-- Bookmarks --}}
            @if($user->bookmarkedCourses->isNotEmpty())
                <h2 style="font-size:1.3rem;margin-bottom:14px;">{{ __('app.saved_courses') }}</h2>
                <div class="grid-2" style="margin-bottom:28px;">
                    @foreach($user->bookmarkedCourses as $bc)
                        <div class="card" style="padding:18px;">
                            <span class="badge badge-primary" style="margin-bottom:6px;">{{ $bc->category->translated('name') }}</span>
                            <h3 style="font-size:1rem;margin-bottom:10px;">{{ $bc->translated('title') }}</h3>
                            <a href="{{ route('courses.show', $bc) }}" class="btn-secondary btn-sm">{{ __('app.view_course') }}</a>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>

        <aside style="display:flex;flex-direction:column;gap:20px;">
            {{-- Badges --}}
            <div class="card">
                <h3 style="font-size:1.1rem;margin-bottom:12px;">{{ __('app.badges_earned') }}</h3>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    @forelse($user->badges as $badge)
                        <div style="display:flex;align-items:center;gap:10px;padding:10px;border-radius:12px;background:var(--surface-soft);">
                            <span style="width:32px;height:32px;border-radius:10px;background:{{ $badge->color }};color:#fff;display:grid;place-items:center;font-weight:800;">&#9733;</span>
                            <div>
                                <strong style="font-size:0.9rem;display:block;">{{ $badge->translated('name') }}</strong>
                                <span style="font-size:0.78rem;color:var(--text-muted);">{{ $badge->translated('description') }}</span>
                            </div>
                        </div>
                    @empty
                        <p style="font-size:0.86rem;color:var(--text-muted);margin:0;">Selesaikan materi untuk membuka lencana pertama!</p>
                    @endforelse
                </div>
            </div>

            {{-- Weekly Leaderboard --}}
            <div class="card">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
                    <h3 style="font-size:1.1rem;margin:0;">{{ __('app.weekly_leaderboard') }}</h3>
                    <a href="{{ route('leaderboard') }}" style="font-size:0.82rem;color:var(--primary);font-weight:600;">Semua &rarr;</a>
                </div>
                <div style="display:flex;flex-direction:column;gap:10px;">
                    @foreach($topLeaders as $idx => $leader)
                        <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:12px;background:{{ $leader->id === $user->id ? 'rgba(109,93,246,0.1)' : 'var(--surface-soft)' }};">
                            <div style="display:flex;align-items:center;gap:8px;">
                                <strong style="width:20px;">#{{ $idx+1 }}</strong>
                                <x-avatar :user="$leader" :size="28" />
                                <span style="font-size:0.86rem;font-weight:600;">{{ $leader->name }}</span>
                            </div>
                            <span style="font-size:0.82rem;font-weight:700;color:var(--mint);">{{ $leader->xp }} XP</span>
                        </div>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
    <style>
        @media (max-width: 900px) { .dash-grid { grid-template-columns: 1fr !important; } }
    </style>
</div>
@endsection
