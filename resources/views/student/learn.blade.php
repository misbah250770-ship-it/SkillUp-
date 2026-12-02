@extends('layouts.app')

@section('title', $currentLesson->translated('title') . ' — ' . $course->translated('title'))

@section('content')
<div class="container" style="padding-top:24px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;">
        <div>
            <a href="{{ route('courses.show', $course) }}" style="font-size:0.86rem;color:var(--primary);font-weight:600;">&larr; {{ $course->translated('title') }}</a>
            <h1 style="font-size:1.55rem;margin:4px 0 0;">{{ $currentLesson->translated('title') }}</h1>
        </div>
        <div style="display:flex;align-items:center;gap:12px;">
            <span class="badge badge-mint">{{ $enrollment->progress_percent }}% Complete</span>
            @if($certificate)
                <a href="{{ route('certificate.show', $course) }}" class="btn-primary btn-sm">{{ __('app.claim_certificate') }}</a>
            @endif
        </div>
    </div>

    <div class="split-layout">
        {{-- Sidebar Modules & Lessons --}}
        <aside class="card" style="padding:18px;">
            <div style="margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;font-size:0.8rem;margin-bottom:6px;">
                    <span>Progres Kursus</span><strong>{{ $enrollment->progress_percent }}%</strong>
                </div>
                <div class="progress-track"><div class="progress-fill" style="width:{{ $enrollment->progress_percent }}%;"></div></div>
            </div>

            @foreach($course->modules as $module)
                <div style="margin-bottom:14px;">
                    <div style="font-size:0.82rem;font-weight:700;color:var(--primary);margin-bottom:6px;">{{ $module->translated('title') }}</div>
                    <div style="display:flex;flex-direction:column;gap:6px;">
                        @foreach($module->lessons as $l)
                            @php $done = in_array($l->id, $completedLessonIds); @endphp
                            <a href="{{ route('learn.show', [$course, $l]) }}"
                               style="display:flex;justify-content:space-between;align-items:center;gap:8px;padding:9px 11px;border-radius:12px;font-size:0.86rem;background:{{ $l->id === $currentLesson->id ? 'rgba(109,93,246,0.14)' : 'var(--surface-soft)' }};font-weight:{{ $l->id === $currentLesson->id ? '700' : '500' }};">
                                <span>{{ $l->translated('title') }}</span>
                                <span style="color:{{ $done ? 'var(--mint)' : 'var(--text-muted)' }};font-weight:700;">{!! $done ? '&#10003;' : '&bull;' !!}</span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endforeach

            @if($course->quiz)
                <a href="{{ route('quiz.show', $course) }}" class="btn-secondary btn-sm" style="width:100%;margin-top:6px;">{{ __('app.take_quiz') }}</a>
            @endif
        </aside>

        {{-- Main Lesson Content --}}
        <div style="display:flex;flex-direction:column;gap:20px;">
            <div class="card">
                @if($embed = $currentLesson->youtubeEmbedUrl())
                    <div style="aspect-ratio:16/9;border-radius:16px;overflow:hidden;margin-bottom:20px;background:#0F1020;">
                        <iframe src="{{ $embed }}" title="{{ $currentLesson->translated('title') }}" loading="lazy" style="width:100%;height:100%;border:0;" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @endif

                <div style="font-size:0.98rem;line-height:1.75;color:var(--text);">
                    {!! $currentLesson->translated('content') !!}
                </div>

                <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-top:24px;padding-top:18px;border-top:1px solid var(--border);">
                    <div style="display:flex;gap:10px;">
                        @if($prevLesson)
                            <a href="{{ route('learn.show', [$course, $prevLesson]) }}" class="btn-secondary btn-sm">&larr; {{ __('app.prev_lesson') }}</a>
                        @endif
                        @if($nextLesson)
                            <a href="{{ route('learn.show', [$course, $nextLesson]) }}" class="btn-secondary btn-sm">{{ __('app.next_lesson') }} &rarr;</a>
                        @endif
                    </div>

                    @if(in_array($currentLesson->id, $completedLessonIds))
                        <span class="badge badge-mint" style="padding:10px 18px;font-size:0.9rem;">&#10003; {{ __('app.lesson_completed') }}</span>
                    @else
                        <form action="{{ route('learn.complete', [$course, $currentLesson]) }}" method="POST" style="margin:0;">
                            @csrf
                            <button type="submit" class="btn-primary">{{ __('app.mark_complete') }} (+{{ $currentLesson->xp_reward }} XP)</button>
                        </form>
                    @endif
                </div>
            </div>

            {{-- Personal Notes --}}
            <div class="card">
                <h2 style="font-size:1.1rem;margin-bottom:10px;">{{ __('app.personal_notes') }}</h2>
                <form action="{{ route('learn.note', [$course, $currentLesson]) }}" method="POST">
                    @csrf
                    <textarea name="note" rows="3" class="form-control" placeholder="Tulis rangkuman pribadimu untuk materi ini...">{{ old('note', $currentProgress?->note) }}</textarea>
                    <button type="submit" class="btn-secondary btn-sm" style="margin-top:10px;">{{ __('app.save_note') }}</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
