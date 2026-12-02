@props(['user', 'size' => 42])
@php
$avatar = $user->avatar ?? 'avatar-1';
$colors = [
    'avatar-1' => '#6D5DF6',
    'avatar-2' => '#10B981',
    'avatar-3' => '#EC4899',
    'avatar-4' => '#F59E0B',
    'avatar-5' => '#3B82F6',
    'avatar-admin' => '#1B1B2F',
];
$bg = $colors[$avatar] ?? '#6D5DF6';
@endphp
@if(str_starts_with($avatar, 'data:image/'))
    <img src="{{ $avatar }}" alt="{{ $user->name }}" loading="lazy" style="width:{{ $size }}px;height:{{ $size }}px;border-radius:9999px;object-fit:cover;border:2px solid var(--border);">
@else
    <div style="width:{{ $size }}px;height:{{ $size }}px;border-radius:9999px;background:{{ $bg }};color:#fff;display:inline-grid;place-items:center;font-weight:700;font-size:{{ max(12, (int)round($size*0.36)) }}px;flex-shrink:0;">
        {{ $user->initials() }}
    </div>
@endif
