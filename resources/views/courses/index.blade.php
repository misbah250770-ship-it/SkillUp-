@extends('layouts.app')

@section('title', __('app.catalog') . ' — SkillUp')

@section('content')
<div class="container" style="padding-top:28px;">
    <div style="margin-bottom:28px;">
        <h1 style="font-size:clamp(1.8rem,3.4vw,2.5rem);margin-bottom:8px;">{{ __('app.catalog') }}</h1>
        <p style="color:var(--text-muted);margin:0;">{{ __('app.categories_subtitle') }}</p>
    </div>

    <form method="GET" action="{{ route('courses.index') }}" class="card" style="margin-bottom:28px;padding:18px;">
        <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr auto;gap:12px;align-items:center;" class="catalog-filter-grid">
            <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="{{ __('app.search_placeholder') }}">

            <select name="category" class="form-control">
                <option value="">{{ __('app.all_categories') }}</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') === $cat->slug)>{{ $cat->translated('name') }}</option>
                @endforeach
            </select>

            <select name="level" class="form-control">
                <option value="">{{ __('app.all_levels') }}</option>
                <option value="beginner" @selected(request('level') === 'beginner')>{{ __('app.level_beginner') }}</option>
                <option value="intermediate" @selected(request('level') === 'intermediate')>{{ __('app.level_intermediate') }}</option>
                <option value="advanced" @selected(request('level') === 'advanced')>{{ __('app.level_advanced') }}</option>
            </select>

            <select name="sort" class="form-control">
                <option value="popular" @selected($sort === 'popular')>{{ __('app.sort_popular') }}</option>
                <option value="rating" @selected($sort === 'rating')>{{ __('app.sort_rating') }}</option>
                <option value="newest" @selected($sort === 'newest')>{{ __('app.sort_newest') }}</option>
                <option value="title" @selected($sort === 'title')>{{ __('app.sort_title') }}</option>
            </select>

            <button type="submit" class="btn-primary btn-sm" style="height:44px;">Filter</button>
        </div>
    </form>
    <style>
        @media (max-width: 900px) { .catalog-filter-grid { grid-template-columns: 1fr !important; } }
    </style>

    @if($courses->isEmpty())
        <div class="card" style="text-align:center;padding:48px 24px;">
            <p style="color:var(--text-muted);margin-bottom:16px;">{{ __('app.no_courses_found') }}</p>
            <a href="{{ route('courses.index') }}" class="btn-secondary btn-sm">Reset Filter</a>
        </div>
    @else
        <div class="grid-3">
            @foreach($courses as $course)
                <article class="card card-hover" data-tilt style="display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <x-course-thumb :theme="$course->thumbnail_theme" :title="$course->translated('title')" />
                        <div style="display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;">
                            <span class="badge badge-primary">{{ $course->category->translated('name') }}</span>
                            <div style="display:flex;align-items:center;gap:8px;">
                                <span style="font-size:0.84rem;font-weight:700;color:#F59E0B;">&#9733; {{ number_format($course->rating, 1) }}</span>
                                @auth
                                    <form action="{{ route('courses.bookmark', $course) }}" method="POST" style="margin:0;">
                                        @csrf
                                        <button type="submit" class="icon-btn" style="width:30px;height:30px;" title="{{ in_array($course->id, $bookmarkedIds) ? __('app.bookmarked') : __('app.bookmark') }}">
                                            <svg width="14" height="14" viewBox="0 0 24 24" fill="{{ in_array($course->id, $bookmarkedIds) ? 'var(--primary)' : 'none' }}" stroke="currentColor" stroke-width="2"><path d="m19 21-7-4-7 4V5a2 2 0 0 1 2-2h10a2 2 0 0 1 2 2v16z"/></svg>
                                        </button>
                                    </form>
                                @endauth
                            </div>
                        </div>
                        <h2 style="font-size:1.15rem;margin-bottom:8px;">
                            <a href="{{ route('courses.show', $course) }}">{{ $course->translated('title') }}</a>
                        </h2>
                        <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:14px;">{{ Str::limit($course->translated('description'), 105) }}</p>
                    </div>

                    <div>
                        <div style="display:flex;justify-content:space-between;font-size:0.8rem;color:var(--text-muted);margin-bottom:12px;">
                            <span>{{ __('app.level_' . $course->level) }} &bull; {{ $course->duration_hours }} {{ __('app.hours') }}</span>
                            <span>{{ __('app.lessons_count', ['count' => $course->lessons_count]) }}</span>
                        </div>
                        <a href="{{ route('courses.show', $course) }}" class="btn-primary btn-sm" style="width:100%;">{{ __('app.view_course') }}</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="margin-top:28px;">
            {{ $courses->links() }}
        </div>
    @endif
</div>
@endsection
