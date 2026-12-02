<!DOCTYPE html>
<html lang="{{ app()->getLocale() }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SkillUp — ' . __('app.tagline'))</title>
    <meta name="description" content="@yield('meta_description', __('app.hero_subtitle'))">
    <meta property="og:title" content="@yield('title', 'SkillUp — ' . __('app.tagline'))">
    <meta property="og:description" content="@yield('meta_description', __('app.hero_subtitle'))">
    <meta property="og:type" content="website">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=Plus+Jakarta+Sans:wght@600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/skillup.css') }}">
    @stack('head')
</head>
<body>
    <header class="navbar-wrap" id="navbar-wrap">
        <nav class="navbar" aria-label="Main Navigation">
            <a href="{{ route('home') }}" class="brand">
                <span class="brand-mark" aria-hidden="true">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="M3 17l6-6 4 4 8-8"/><path d="M17 7h4v4"/></svg>
                </span>
                <span>Skill<span class="gradient-text">Up</span></span>
            </a>

            <div class="nav-links">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">{{ __('app.home') }}</a>
                <a href="{{ route('courses.index') }}" class="{{ request()->routeIs('courses.*') ? 'active' : '' }}">{{ __('app.courses') }}</a>
                <a href="{{ route('leaderboard') }}" class="{{ request()->routeIs('leaderboard') ? 'active' : '' }}">{{ __('app.leaderboard') }}</a>
                <a href="{{ route('about') }}" class="{{ request()->routeIs('about') ? 'active' : '' }}">{{ __('app.about') }}</a>
                <a href="{{ route('contact') }}" class="{{ request()->routeIs('contact') ? 'active' : '' }}">{{ __('app.contact') }}</a>
            </div>

            <div class="nav-actions">
                <div class="lang-switch" aria-label="Language switcher">
                    <a href="{{ route('locale.switch', 'id') }}" class="{{ app()->getLocale() === 'id' ? 'active' : '' }}">ID</a>
                    <a href="{{ route('locale.switch', 'en') }}" class="{{ app()->getLocale() === 'en' ? 'active' : '' }}">EN</a>
                </div>

                <button type="button" id="theme-toggle" class="icon-btn" aria-label="Toggle theme" title="Toggle Dark/Light Mode">
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                    <svg class="icon-sun" style="display:none" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2M12 20v2M4.93 4.93l1.41 1.41M17.66 17.66l1.41 1.41M2 12h2M20 12h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/></svg>
                </button>

                <div class="nav-desktop-auth" style="display:flex;align-items:center;gap:8px;">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="btn-secondary btn-sm">{{ __('app.admin_panel') }}</a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn-secondary btn-sm">{{ __('app.dashboard') }}</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" style="margin:0">
                            @csrf
                            <button type="submit" class="btn-primary btn-sm">{{ __('app.logout') }}</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-secondary btn-sm">{{ __('app.login') }}</a>
                        <a href="{{ route('register') }}" class="btn-primary btn-sm">{{ __('app.register') }}</a>
                    @endauth
                </div>

                <button type="button" id="mobile-menu-toggle" class="icon-btn mobile-toggle" aria-label="Open menu">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="4" x2="20" y1="7" y2="7"/><line x1="4" x2="20" y1="12" y2="12"/><line x1="4" x2="20" y1="17" y2="17"/></svg>
                </button>
            </div>
        </nav>

        <div class="mobile-menu" id="mobile-menu">
            <a href="{{ route('home') }}">{{ __('app.home') }}</a>
            <a href="{{ route('courses.index') }}">{{ __('app.courses') }}</a>
            <a href="{{ route('leaderboard') }}">{{ __('app.leaderboard') }}</a>
            <a href="{{ route('about') }}">{{ __('app.about') }}</a>
            <a href="{{ route('contact') }}">{{ __('app.contact') }}</a>
            <hr style="border:none;border-top:1px solid var(--border);margin:4px 0">
            @auth
                <a href="{{ auth()->user()->isAdmin() ? route('admin.dashboard') : route('dashboard') }}" class="btn-secondary btn-sm">{{ auth()->user()->isAdmin() ? __('app.admin_panel') : __('app.dashboard') }}</a>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn-primary btn-sm" style="width:100%">{{ __('app.logout') }}</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn-secondary btn-sm">{{ __('app.login') }}</a>
                <a href="{{ route('register') }}" class="btn-primary btn-sm">{{ __('app.register') }}</a>
            @endauth
        </div>
    </header>

    <main>
        @if(session('success'))
            <div class="container" style="margin-top:12px;">
                <div class="alert alert-success" role="status">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6 9 17l-5-5"/></svg>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="container" style="margin-top:12px;">
                <div class="alert alert-error" role="alert">
                    <span>{{ session('error') }}</span>
                </div>
            </div>
        @endif

        @yield('content')
    </main>

    <footer style="border-top:1px solid var(--border); background:var(--surface); margin-top:72px; padding:48px 0 32px;">
        <div class="container">
            <div class="grid-4" style="gap:32px; margin-bottom:36px;">
                <div>
                    <a href="{{ route('home') }}" class="brand" style="margin-bottom:12px;">
                        <span class="brand-mark"><svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6"><path d="M3 17l6-6 4 4 8-8"/><path d="M17 7h4v4"/></svg></span>
                        <span>Skill<span class="gradient-text">Up</span></span>
                    </a>
                    <p style="color:var(--text-muted); font-size:0.9rem; margin:0;">
                        {{ __('app.tagline') }}.
                    </p>
                </div>
                <div>
                    <h4 style="font-size:0.95rem; margin-bottom:12px;">{{ __('app.courses') }}</h4>
                    <div style="display:flex;flex-direction:column;gap:8px;font-size:0.88rem;color:var(--text-muted);">
                        <a href="{{ route('courses.index') }}">{{ __('app.catalog') }}</a>
                        <a href="{{ route('leaderboard') }}">{{ __('app.leaderboard') }}</a>
                        <a href="{{ route('register') }}">{{ __('app.register') }}</a>
                    </div>
                </div>
                <div>
                    <h4 style="font-size:0.95rem; margin-bottom:12px;">SkillUp</h4>
                    <div style="display:flex;flex-direction:column;gap:8px;font-size:0.88rem;color:var(--text-muted);">
                        <a href="{{ route('about') }}">{{ __('app.about') }}</a>
                        <a href="{{ route('contact') }}">{{ __('app.contact') }}</a>
                        <a href="{{ route('privacy') }}">{{ __('app.privacy') }}</a>
                    </div>
                </div>
                <div>
                    <h4 style="font-size:0.95rem; margin-bottom:12px;">Portal</h4>
                    <div style="display:flex;flex-direction:column;gap:8px;font-size:0.88rem;color:var(--text-muted);">
                        <a href="{{ route('login') }}">{{ __('app.login') }}</a>
                        <a href="{{ route('admin.login') }}">{{ __('app.admin_panel') }}</a>
                        <span>hello@skillup.test</span>
                    </div>
                </div>
            </div>
            <div style="border-top:1px solid var(--border); padding-top:20px; display:flex; flex-wrap:wrap; justify-content:space-between; gap:12px; font-size:0.85rem; color:var(--text-muted);">
                <span>&copy; {{ date('Y') }} SkillUp. {{ __('app.tagline') }}.</span>
                <span>ID / EN &bull; Laravel &amp; SQLite</span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/three@0.160.0/build/three.min.js" defer></script>
    <script src="{{ asset('js/skillup.js') }}" defer></script>
    @stack('scripts')
</body>
</html>
