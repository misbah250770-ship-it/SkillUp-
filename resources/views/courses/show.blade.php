@extends('layouts.app')

@section('title', $course->translated('title') . ' — SkillUp')

@section('content')
<div class="container" style="padding-top:28px;">
    <div style="display:grid;grid-template-columns:1.35fr 0.85fr;gap:28px;align-items:start;" class="course-detail-grid">
        <div>
            <div style="display:flex;flex-wrap:wrap;gap:8px;margin-bottom:14px;">
                <span class="badge badge-primary">{{ $course->category->translated('name') }}</span>
                <span class="badge badge-mint">{{ __('app.level_' . $course->level) }}</span>
                <span class="badge badge-amber">&#9733; {{ number_format($course->rating, 1) }}</span>
            </div>

            <h1 style="font-size:clamp(1.75rem,3.4vw,2.45rem);margin-bottom:14px;">{{ $course->translated('title') }}</h1>
            <p style="font-size:1.02rem;color:var(--text-muted);margin-bottom:24px;">{{ $course->translated('description') }}</p>

            {{-- Curriculum --}}
            <div class="card" style="margin-bottom:24px;">
                <h2 style="font-size:1.25rem;margin-bottom:16px;">{{ __('app.curriculum') }}</h2>
                @foreach($course->modules as $module)
                    <div style="margin-bottom:18px;">
                        <h3 style="font-size:1rem;color:var(--primary);margin-bottom:10px;">{{ $loop->iteration }}. {{ $module->translated('title') }}</h3>
                        <div style="display:flex;flex-direction:column;gap:8px;">
                            @foreach($module->lessons as $lesson)
                                <div style="display:flex;justify-content:space-between;align-items:center;padding:10px 14px;border-radius:12px;background:var(--surface-soft);">
                                    <span style="font-size:0.9rem;font-weight:500;">{{ $lesson->translated('title') }}</span>
                                    <span style="font-size:0.8rem;color:var(--text-muted);">{{ $lesson->duration_minutes }} min</span>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endforeach

                @if($course->quiz)
                    <div style="padding:14px;border-radius:14px;background:var(--mint-soft);display:flex;justify-content:space-between;align-items:center;">
                        <div>
                            <strong style="color:var(--mint);display:block;">{{ $course->quiz->translated('title') }}</strong>
                            <span style="font-size:0.83rem;color:var(--text-muted);">{{ $course->quiz->questions->count() }} soal &bull; {{ $course->quiz->time_limit_minutes }} min</span>
                        </div>
                        @if($enrollment)
                            <a href="{{ route('quiz.show', $course) }}" class="btn-secondary btn-sm">{{ __('app.take_quiz') }}</a>
                        @endif
                    </div>
                @endif
            </div>

            {{-- Reviews --}}
            <div class="card" style="margin-bottom:24px;">
                <h2 style="font-size:1.25rem;margin-bottom:16px;">{{ __('app.reviews') }} ({{ $course->reviews->count() }})</h2>
                @auth
                    @if($enrollment)
                        <form action="{{ route('courses.reviews.store', $course) }}" method="POST" style="margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--border);">
                            @csrf
                            <div style="display:flex;gap:12px;align-items:center;margin-bottom:10px;">
                                <label class="form-label" style="margin:0;">Rating:</label>
                                <select name="rating" class="form-control" style="width:auto;">
                                    @for($r=5; $r>=1; $r--)
                                        <option value="{{ $r }}">{{ $r }} &#9733;</option>
                                    @endfor
                                </select>
                            </div>
                            <textarea name="comment" rows="2" class="form-control" placeholder="{{ __('app.write_review') }}..." required></textarea>
                            <button type="submit" class="btn-primary btn-sm" style="margin-top:10px;">{{ __('app.submit_review') }}</button>
                        </form>
                    @endif
                @endauth

                <div style="display:flex;flex-direction:column;gap:14px;">
                    @forelse($course->reviews as $rev)
                        <div style="padding:12px 14px;border-radius:14px;background:var(--surface-soft);">
                            <div style="display:flex;justify-content:space-between;margin-bottom:4px;">
                                <strong>{{ $rev->user->name }}</strong>
                                <span style="color:#F59E0B;font-weight:700;">{{ str_repeat('★', $rev->rating) }}</span>
                            </div>
                            <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">{{ $rev->comment }}</p>
                        </div>
                    @empty
                        <p style="color:var(--text-muted);font-size:0.9rem;margin:0;">Belum ada ulasan untuk kursus ini.</p>
                    @endforelse
                </div>
            </div>

            {{-- Discussion Forum --}}
            <div class="card">
                <h2 style="font-size:1.25rem;margin-bottom:16px;">{{ __('app.discussion_forum') }}</h2>
                @auth
                    <form action="{{ route('courses.discussions.store', $course) }}" method="POST" style="margin-bottom:20px;padding-bottom:18px;border-bottom:1px solid var(--border);">
                        @csrf
                        <input type="text" name="title" class="form-control" placeholder="{{ __('app.ask_question') }}..." style="margin-bottom:8px;">
                        <textarea name="body" rows="2" class="form-control" placeholder="Detail pertanyaan atau topik diskusi..." required></textarea>
                        <button type="submit" class="btn-secondary btn-sm" style="margin-top:10px;">{{ __('app.ask_question') }}</button>
                    </form>
                @endauth

                <div style="display:flex;flex-direction:column;gap:16px;">
                    @forelse($course->discussions as $thread)
                        <div style="padding:14px;border-radius:16px;border:1px solid var(--border);">
                            <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px;">
                                <strong>{{ $thread->title ?: $thread->user->name }}</strong>
                                @if($thread->is_resolved)
                                    <span class="badge badge-mint">Resolved</span>
                                @endif
                            </div>
                            <p style="margin:0 0 8px;font-size:0.9rem;color:var(--text-muted);">{{ $thread->body }}</p>
                            <div style="font-size:0.78rem;color:var(--text-muted);margin-bottom:10px;">{{ $thread->user->name }} &bull; {{ $thread->created_at->diffForHumans() }}</div>

                            @foreach($thread->replies as $reply)
                                <div style="margin-left:18px;padding:10px 12px;border-radius:12px;background:var(--surface-soft);margin-bottom:8px;">
                                    <strong style="font-size:0.84rem;">{{ $reply->user->name }}</strong>
                                    <p style="margin:4px 0 0;font-size:0.85rem;color:var(--text-muted);">{{ $reply->body }}</p>
                                </div>
                            @endforeach

                            @auth
                                <form action="{{ route('courses.discussions.store', $course) }}" method="POST" style="margin-left:18px;display:flex;gap:8px;">
                                    @csrf
                                    <input type="hidden" name="parent_id" value="{{ $thread->id }}">
                                    <input type="text" name="body" class="form-control" placeholder="{{ __('app.post_reply') }}..." required>
                                    <button type="submit" class="btn-secondary btn-sm">{{ __('app.post_reply') }}</button>
                                </form>
                            @endauth
                        </div>
                    @empty
                        <p style="color:var(--text-muted);font-size:0.9rem;margin:0;">Belum ada topik diskusi. Jadilah yang pertama bertanya!</p>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Right Sidebar --}}
        <aside class="card" style="position:sticky;top:92px;">
            <x-course-thumb :theme="$course->thumbnail_theme" :title="$course->translated('title')" />

            <div style="margin:18px 0;">
                <div style="font-size:0.82rem;color:var(--text-muted);margin-bottom:4px;">{{ __('app.instructor') }}</div>
                <strong style="font-size:1.05rem;display:block;">{{ $course->instructor_name }}</strong>
                <span style="font-size:0.85rem;color:var(--primary);">{{ $course->translated('instructor_title') }}</span>
            </div>

            <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px;padding:14px 0;border-top:1px solid var(--border);border-bottom:1px solid var(--border);margin-bottom:18px;font-size:0.85rem;">
                <div><strong>{{ $course->duration_hours }} {{ __('app.hours') }}</strong><br><span style="color:var(--text-muted);">Durasi</span></div>
                <div><strong>{{ number_format($course->students_count) }}</strong><br><span style="color:var(--text-muted);">{{ __('app.stats_learners') }}</span></div>
            </div>

            @auth
                @if($enrollment)
                    <div style="margin-bottom:12px;">
                        <div style="display:flex;justify-content:space-between;font-size:0.82rem;margin-bottom:6px;">
                            <span>Progres</span><strong>{{ $enrollment->progress_percent }}%</strong>
                        </div>
                        <div class="progress-track"><div class="progress-fill" style="width:{{ $enrollment->progress_percent }}%;"></div></div>
                    </div>
                    <a href="{{ route('learn.show', $course) }}" class="btn-primary" style="width:100%;margin-bottom:10px;">{{ __('app.continue_learning') }}</a>
                @else
                    <form action="{{ route('courses.enroll', $course) }}" method="POST" style="margin-bottom:10px;">
                        @csrf
                        <button type="submit" class="btn-primary" style="width:100%;">{{ __('app.enroll_now') }}</button>
                    </form>
                @endif

                <form action="{{ route('courses.bookmark', $course) }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-secondary" style="width:100%;">
                        {{ $isBookmarked ? __('app.bookmarked') : __('app.bookmark') }}
                    </button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-primary" style="width:100%;margin-bottom:10px;">{{ __('app.enroll_now') }}</a>
                <a href="{{ route('register') }}" class="btn-secondary" style="width:100%;">{{ __('app.register') }}</a>
            @endauth
        </aside>
    </div>
    <style>
        @media (max-width: 900px) { .course-detail-grid { grid-template-columns: 1fr !important; } }
    </style>
</div>
@endsection
