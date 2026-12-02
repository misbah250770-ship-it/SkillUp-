@props(['theme' => 'violet', 'title' => 'SkillUp Course'])
@php
$palettes = [
    'violet'  => ['#6D5DF6', '#A78BFA'],
    'indigo'  => ['#4F46E5', '#818CF8'],
    'pink'    => ['#EC4899', '#F472B6'],
    'teal'    => ['#0D9488', '#2DD4BF'],
    'emerald' => ['#059669', '#34D399'],
    'amber'   => ['#D97706', '#FBBF24'],
    'blue'    => ['#2563EB', '#60A5FA'],
];
[$c1, $c2] = $palettes[$theme] ?? $palettes['violet'];
@endphp
<div style="border-radius:16px; overflow:hidden; aspect-ratio:16/9; background:linear-gradient(135deg, {{ $c1 }}, {{ $c2 }}); position:relative; display:flex; align-items:center; justify-content:center;">
    <svg viewBox="0 0 320 180" style="width:100%; height:100%;" aria-label="{{ $title }}" role="img">
        <defs>
            <linearGradient id="bg-{{ $theme }}-{{ md5($title) }}" x1="0" y1="0" x2="1" y2="1">
                <stop offset="0%" stop-color="{{ $c1 }}"/>
                <stop offset="100%" stop-color="{{ $c2 }}"/>
            </linearGradient>
        </defs>
        <rect width="320" height="180" fill="url(#bg-{{ $theme }}-{{ md5($title) }})"/>
        <circle cx="265" cy="36" r="52" fill="rgba(255,255,255,0.13)"/>
        <circle cx="48" cy="155" r="64" fill="rgba(255,255,255,0.1)"/>
        <rect x="64" y="42" width="192" height="96" rx="18" fill="rgba(255,255,255,0.18)" stroke="rgba(255,255,255,0.38)"/>
        <rect x="84" y="64" width="84" height="12" rx="6" fill="rgba(255,255,255,0.88)"/>
        <rect x="84" y="86" width="136" height="8" rx="4" fill="rgba(255,255,255,0.55)"/>
        <rect x="84" y="102" width="102" height="8" rx="4" fill="rgba(255,255,255,0.45)"/>
        <circle cx="226" cy="96" r="18" fill="rgba(255,255,255,0.9)"/>
        <polygon points="222,88 235,96 222,104" fill="{{ $c1 }}"/>
    </svg>
</div>
