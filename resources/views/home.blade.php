@extends('layouts.app')

@section('title', 'SkillUp — ' . __('app.tagline'))

@section('content')
{{-- 1. Editorial Hero + Particles + 3D Object --}}
<section class="hero-section">
    <div class="hero-glow"></div>
    <canvas id="hero-particles" class="hero-particles" aria-hidden="true"></canvas>

    <div class="container">
        <div class="hero-grid">
            <div>
                <div class="hero-badge">
                    <span style="width:8px;height:8px;border-radius:9999px;background:var(--mint);"></span>
                    {{ __('app.hero_badge') }}
                </div>
                <h1 class="hero-title">
                    @if(app()->getLocale() === 'en')
                        Build <span class="gradient-text">Real Skills</span> for Your Digital Future.
                    @else
                        Bangun <span class="gradient-text">Skill Nyata</span> untuk Masa Depan Digitalmu.
                    @endif
                </h1>
                <p class="hero-sub">{{ __('app.hero_subtitle') }}</p>

                <div class="hero-ctas">
                    <a href="{{ route('courses.index') }}" class="btn-primary" data-magnetic>
                        {{ __('app.hero_cta_primary') }}
                        <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M5 12h14"/><path d="m12 5 7 7-7 7"/></svg>
                    </a>
                    @auth
                        <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn-secondary" data-magnetic>
                            {{ auth()->user()->isAdmin() ? __('app.admin_panel') : __('app.dashboard') }}
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary" data-magnetic>
                            {{ __('app.hero_cta_secondary') }}
                        </a>
                    @endauth
                </div>

                <div class="social-proof">
                    <div class="avatar-stack" aria-hidden="true">
                        <span style="background:#6D5DF6;">NP</span>
                        <span style="background:#10B981;">RW</span>
                        <span style="background:#EC4899;">TK</span>
                        <span style="background:#F59E0B;">BM</span>
                    </div>
                    <span>{{ __('app.joined_learners', ['count' => number_format($stats['learners'])]) }}</span>
                </div>
            </div>

            <div class="hero-3d-stage" aria-label="SkillUp 3D Interactive Emblem">
                <canvas id="hero-3d-canvas"></canvas>
                <div id="hero-3d-fallback" style="display:flex;align-items:center;justify-content:center;padding:32px;">
                    <svg width="160" height="160" viewBox="0 0 160 160" fill="none" aria-hidden="true">
                        <defs>
                            <linearGradient id="fbG" x1="0" y1="0" x2="160" y2="160">
                                <stop offset="0%" stop-color="#6D5DF6"/>
                                <stop offset="100%" stop-color="#A78BFA"/>
                            </linearGradient>
                        </defs>
                        <circle cx="80" cy="80" r="68" stroke="#10B981" stroke-width="4" stroke-dasharray="10 8"/>
                        <rect x="34" y="42" width="42" height="68" rx="8" fill="url(#fbG)" transform="rotate(-8 55 76)"/>
                        <rect x="84" y="42" width="42" height="68" rx="8" fill="#A78BFA" transform="rotate(8 105 76)"/>
                    </svg>
                </div>
                <div class="hero-3d-badge">
                    <div>
                        <strong style="display:block;">SkillUp Interactive 3D</strong>
                        <span style="color:var(--text-muted);font-size:0.78rem;">{{ app()->getLocale() === 'en' ? 'Move cursor to interact' : 'Gerakkan kursor untuk berinteraksi' }}</span>
                    </div>
                    <span class="badge badge-mint">WebGL + Canvas</span>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- 2. Giant Kinetic Marquee --}}
<div class="marquee-band" aria-hidden="true">
    <div class="marquee-track" id="marquee-track">
        @for($i = 0; $i < 4; $i++)
            <div class="marquee-item">
                LEARN <span>&bull;</span> PRACTICE <span>&bull;</span> GROW <span>&bull;</span> BELAJAR <span>&bull;</span> LATIHAN <span>&bull;</span> BERKEMBANG <span>&bull;</span>
            </div>
        @endfor
    </div>
</div>

{{-- 3. Stats Counters --}}
<section style="padding:56px 0 28px;">
    <div class="container">
        <div class="stats-grid" data-reveal>
            <div class="card card-hover" style="text-align:center;">
                <div class="font-heading gradient-text" style="font-size:2.1rem;font-weight:800;" data-counter="{{ $stats['learners'] }}" data-suffix="+">0</div>
                <div style="color:var(--text-muted);font-size:0.9rem;font-weight:600;">{{ __('app.stats_learners') }}</div>
            </div>
            <div class="card card-hover" style="text-align:center;">
                <div class="font-heading gradient-text" style="font-size:2.1rem;font-weight:800;" data-counter="{{ $stats['courses'] }}" data-suffix="+">0</div>
                <div style="color:var(--text-muted);font-size:0.9rem;font-weight:600;">{{ __('app.stats_courses') }}</div>
            </div>
            <div class="card card-hover" style="text-align:center;">
                <div class="font-heading gradient-text" style="font-size:2.1rem;font-weight:800;" data-counter="{{ $stats['lessons'] }}" data-suffix="+">0</div>
                <div style="color:var(--text-muted);font-size:0.9rem;font-weight:600;">{{ __('app.stats_lessons') }}</div>
            </div>
            <div class="card card-hover" style="text-align:center;">
                <div class="font-heading" style="font-size:2.1rem;font-weight:800;color:var(--mint);" data-counter="{{ $stats['satisfaction'] }}" data-suffix="%">0</div>
                <div style="color:var(--text-muted);font-size:0.9rem;font-weight:600;">{{ __('app.stats_satisfaction') }}</div>
            </div>
        </div>
    </div>
</section>

{{-- 4. Glassmorphism Featured Course Carousel --}}
<section style="padding:44px 0;">
    <div class="container">
        <div style="text-align:center;max-width:640px;margin:0 auto 24px;" data-reveal>
            <h2 style="font-size:clamp(1.6rem,3vw,2.3rem);margin-bottom:8px;">{{ __('app.featured_title') }}</h2>
            <p style="color:var(--text-muted);margin:0;">{{ __('app.featured_subtitle') }}</p>
        </div>

        <div class="carousel-shell" data-reveal>
            <div class="carousel-track" id="glass-carousel-track">
                @foreach($featuredCourses as $course)
                    <article class="glass-card carousel-slide" style="padding:18px;display:flex;flex-direction:column;justify-content:space-between;">
                        <div>
                            <x-course-thumb :theme="$course->thumbnail_theme" :title="$course->translated('title')" />
                            <div style="display:flex;justify-content:space-between;align-items:center;margin:14px 0 8px;">
                                <span class="badge badge-primary">{{ $course->category->translated('name') }}</span>
                                <span style="font-size:0.84rem;font-weight:700;color:#F59E0B;">&#9733; {{ number_format($course->rating, 1) }}</span>
                            </div>
                            <h3 style="font-size:1.1rem;margin-bottom:6px;">{{ $course->translated('title') }}</h3>
                            <p style="font-size:0.86rem;color:var(--text-muted);margin-bottom:14px;">{{ Str::limit($course->translated('description'), 90) }}</p>
                        </div>
                        <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border);padding-top:12px;">
                            <span style="font-size:0.8rem;color:var(--text-muted);">{{ __('app.lessons_count', ['count' => $course->lessons_count]) }}</span>
                            <a href="{{ route('courses.show', $course) }}" class="btn-primary btn-sm">{{ __('app.view_course') }}</a>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="carousel-controls">
                <button type="button" id="carousel-prev" class="icon-btn" aria-label="Previous slide">&larr;</button>
                <div style="display:flex;gap:8px;" aria-hidden="true">
                    @foreach($featuredCourses as $i => $c)
                        <span class="carousel-dot" style="width:9px;height:9px;border-radius:9999px;background:var(--border);transition:background 0.25s;"></span>
                    @endforeach
                </div>
                <button type="button" id="carousel-next" class="icon-btn" aria-label="Next slide">&rarr;</button>
            </div>
        </div>
    </div>
</section>

{{-- 5. Categories with Sliding Pill Filter + 3D Tilt Course Cards --}}
<section style="padding:44px 0;">
    <div class="container">
        <div style="display:flex;flex-wrap:wrap;align-items:flex-end;justify-content:space-between;gap:18px;margin-bottom:28px;" data-reveal>
            <div>
                <h2 style="font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:6px;">{{ __('app.categories_title') }}</h2>
                <p style="color:var(--text-muted);margin:0;">{{ __('app.categories_subtitle') }}</p>
            </div>

            <div class="tab-pills-wrap" id="cat-tabs" role="tablist">
                <span class="tab-pill-indicator" aria-hidden="true"></span>
                <button type="button" class="tab-pill-btn active" data-cat="all">{{ __('app.all_categories') }}</button>
                @foreach($categories as $cat)
                    <button type="button" class="tab-pill-btn" data-cat="{{ $cat->slug }}">{{ $cat->translated('name') }}</button>
                @endforeach
            </div>
        </div>

        <div class="grid-3" id="landing-courses-grid" style="transition:opacity 0.2s ease;">
            @foreach($featuredCourses as $course)
                <article class="card card-hover" data-tilt data-course-cat="{{ $course->category->slug }}" data-reveal style="display:flex;flex-direction:column;justify-content:space-between;">
                    <div>
                        <x-course-thumb :theme="$course->thumbnail_theme" :title="$course->translated('title')" />
                        <div style="display:flex;align-items:center;justify-content:space-between;margin:14px 0 10px;">
                            <span class="badge badge-primary">{{ $course->category->translated('name') }}</span>
                            <span class="badge badge-mint">{{ __('app.level_' . $course->level) }}</span>
                        </div>
                        <h3 style="font-size:1.12rem;margin-bottom:8px;">
                            <a href="{{ route('courses.show', $course) }}">{{ $course->translated('title') }}</a>
                        </h3>
                        <p style="font-size:0.88rem;color:var(--text-muted);margin-bottom:16px;">{{ Str::limit($course->translated('description'), 100) }}</p>
                    </div>
                    <div style="display:flex;align-items:center;justify-content:space-between;border-top:1px solid var(--border);padding-top:14px;">
                        <div style="font-size:0.82rem;color:var(--text-muted);">
                            <strong>{{ $course->instructor_name }}</strong> &bull; {{ $course->duration_hours }} {{ __('app.hours') }}
                        </div>
                        <a href="{{ route('courses.show', $course) }}" class="btn-secondary btn-sm">{{ __('app.view_course') }}</a>
                    </div>
                </article>
            @endforeach
        </div>

        <div style="text-align:center;margin-top:28px;">
            <a href="{{ route('courses.index') }}" class="btn-secondary" data-magnetic>{{ __('app.catalog') }} &rarr;</a>
        </div>
    </div>
</section>

{{-- 6. How It Works --}}
<section style="padding:48px 0;">
    <div class="container">
        <div style="text-align:center;max-width:600px;margin:0 auto 32px;" data-reveal>
            <h2 style="font-size:clamp(1.6rem,3vw,2.2rem);margin-bottom:8px;">{{ __('app.how_title') }}</h2>
            <p style="color:var(--text-muted);margin:0;">{{ __('app.how_subtitle') }}</p>
        </div>
        <div class="grid-3">
            @foreach([1, 2, 3] as $step)
                <div class="card card-hover" data-reveal>
                    <div style="width:44px;height:44px;border-radius:14px;background:var(--gradient);color:#fff;display:grid;place-items:center;font-weight:800;margin-bottom:16px;">0{{ $step }}</div>
                    <h3 style="font-size:1.12rem;margin-bottom:8px;">{{ __('app.how_step_' . $step . '_title') }}</h3>
                    <p style="font-size:0.9rem;color:var(--text-muted);margin:0;">{{ __('app.how_step_' . $step . '_desc') }}</p>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- 7. Testimonials & FAQ --}}
<section style="padding:44px 0;">
    <div class="container">
        <h2 style="font-size:clamp(1.5rem,3vw,2.1rem);text-align:center;margin-bottom:28px;" data-reveal>{{ __('app.testimonials_title') }}</h2>
        <div class="grid-3" style="margin-bottom:56px;">
            @php
                $testimonials = app()->getLocale() === 'en'
                    ? [
                        ['Nadia Pratama', 'Informatics Student', 'The bilingual lessons, interactive quiz timer, and automatic certificate helped me finish my web portfolio faster.'],
                        ['Raka Wijaya', 'Junior Developer', 'The learning room is distraction-free and personal notes per lesson keep all my summaries in one place.'],
                        ['Tari Kusuma', 'Product Designer', 'Clean interface, smooth dark mode, and weekly XP streaks kept me consistent every single day.'],
                    ]
                    : [
                        ['Nadia Pratama', 'Mahasiswa Informatika', 'Materi dwibahasa, kuis berwaktu dengan penjelasan instan, dan sertifikat otomatisnya sangat membantu proyek kuliahku.'],
                        ['Raka Wijaya', 'Junior Developer', 'Halaman belajarnya bersih tanpa gangguan, plus fitur catatan per pelajaran bikin rangkuman selalu rapi.'],
                        ['Tari Kusuma', 'Product Designer', 'Desainnya lega, mode gelapnya nyaman di mata, dan XP streak harian bikin konsisten belajar tiap hari.'],
                    ];
            @endphp
            @foreach($testimonials as $t)
                <div class="card" data-reveal>
                    <p style="font-size:0.92rem;color:var(--text-muted);margin-bottom:16px;">"{{ $t[2] }}"</p>
                    <div style="font-weight:700;font-size:0.95rem;">{{ $t[0] }}</div>
                    <div style="font-size:0.82rem;color:var(--primary);">{{ $t[1] }}</div>
                </div>
            @endforeach
        </div>

        <h2 style="font-size:clamp(1.5rem,3vw,2.1rem);text-align:center;margin-bottom:24px;" data-reveal>{{ __('app.faq_title') }}</h2>
        <div style="max-width:780px;margin:0 auto;display:flex;flex-direction:column;gap:12px;" data-reveal>
            @php
                $faqs = app()->getLocale() === 'en'
                    ? [
                        ['Is SkillUp free to try?', 'Yes! You can register an account or use the demo student account right on the login page to explore courses, quizzes, and certificates.'],
                        ['How do I unlock my course certificate?', 'Once you mark 100% of the lessons in an enrolled course as complete, SkillUp automatically unlocks your personalized certificate ready for PNG download or printing.'],
                        ['Can I switch between Indonesian and English anytime?', 'Yes, click the ID | EN toggle in the top navbar at any time. Both UI labels and course content support Indonesian and English.'],
                    ]
                    : [
                        ['Apakah SkillUp bisa dicoba secara gratis?', 'Ya! Kamu bisa mendaftar akun baru atau memakai akun demo siswa di halaman login untuk mencoba seluruh kursus, kuis, dan sertifikat.'],
                        ['Bagaimana cara mendapatkan sertifikat kelulusan?', 'Setelah menyelesaikan 100% materi pada kursus yang diikuti, sertifikat digital otomatis terbuka dan dapat diunduh sebagai PNG maupun dicetak ke PDF.'],
                        ['Apakah bahasa Indonesia dan Inggris tersedia penuh?', 'Ya, cukup klik tombol ID | EN di navbar atas kapan saja. Seluruh antarmuka maupun konten kursus dan kuis tersedia dalam dua bahasa.'],
                    ];
            @endphp
            @foreach($faqs as $f)
                <details class="card" style="padding:18px 22px;cursor:pointer;">
                    <summary style="font-weight:700;font-size:0.98rem;">{{ $f[0] }}</summary>
                    <p style="margin:10px 0 0;color:var(--text-muted);font-size:0.9rem;">{{ $f[1] }}</p>
                </details>
            @endforeach
        </div>
    </div>
</section>

{{-- 8. Bottom CTA Banner --}}
<section style="padding:24px 0 12px;">
    <div class="container">
        <div class="card" data-reveal style="background:var(--gradient);color:#fff;padding:42px 32px;text-align:center;border:none;">
            <h2 style="font-size:clamp(1.6rem,3vw,2.3rem);margin-bottom:10px;color:#fff;">{{ __('app.cta_banner_title') }}</h2>
            <p style="max-width:580px;margin:0 auto 24px;opacity:0.92;">{{ __('app.cta_banner_desc') }}</p>
            <a href="{{ auth()->check() ? route('courses.index') : route('register') }}" class="btn-secondary" style="background:#fff;color:#1B1B2F;border-color:transparent;" data-magnetic>
                {{ __('app.cta_banner_btn') }} &rarr;
            </a>
        </div>
    </div>
</section>
@endsection
