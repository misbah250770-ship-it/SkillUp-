@extends('layouts.app')

@section('title', __('app.about') . ' — SkillUp')

@section('content')
<div class="container" style="padding:36px 20px;max-width:880px;">
    <div class="card" style="padding:36px;">
        <span class="badge badge-primary" style="margin-bottom:12px;">SkillUp</span>
        <h1 style="font-size:2.1rem;margin-bottom:14px;">{{ __('app.about') }} SkillUp</h1>
        <p style="font-size:1.02rem;color:var(--text-muted);margin-bottom:24px;">
            @if(app()->getLocale() === 'en')
                SkillUp is an interactive web-based education portal crafted for structured, distraction-free learning. We bring together curated modules, video lessons, timed evaluation quizzes, XP progression, and instant completion certificates in one bilingual platform.
            @else
                SkillUp adalah portal edukasi interaktif berbasis web yang dirancang untuk pengalaman belajar terstruktur, bersih, dan bebas gangguan. Kami menyatukan modul kurasi, materi video, kuis evaluasi berwaktu, sistem XP dan lencana, serta sertifikat kelulusan otomatis dalam satu platform dwibahasa.
            @endif
        </p>
        <div class="grid-3">
            <div style="padding:18px;border-radius:16px;background:var(--surface-soft);">
                <h3 style="font-size:1.05rem;">ID / EN</h3>
                <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">Dwibahasa penuh pada antarmuka, materi kursus, dan kuis.</p>
            </div>
            <div style="padding:18px;border-radius:16px;background:var(--surface-soft);">
                <h3 style="font-size:1.05rem;">XP &amp; Badges</h3>
                <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">Gamifikasi sehat dengan streak harian, level, dan papan peringkat.</p>
            </div>
            <div style="padding:18px;border-radius:16px;background:var(--surface-soft);">
                <h3 style="font-size:1.05rem;">Auto Certificate</h3>
                <p style="margin:0;font-size:0.88rem;color:var(--text-muted);">Sertifikat digital otomatis dengan kode unik saat materi 100%.</p>
            </div>
        </div>
    </div>
</div>
@endsection
