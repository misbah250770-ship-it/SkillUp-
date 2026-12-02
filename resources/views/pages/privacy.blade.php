@extends('layouts.app')

@section('title', __('app.privacy') . ' — SkillUp')

@section('content')
<div class="container" style="padding:36px 20px;max-width:820px;">
    <div class="card" style="padding:32px;">
        <h1 style="font-size:1.9rem;margin-bottom:14px;">{{ __('app.privacy') }}</h1>
        <p style="color:var(--text-muted);">SkillUp menghargai privasi setiap pengguna. Informasi akun seperti nama, alamat email, progres pembelajaran, catatan pribadi, riwayat kuis, serta data sertifikat disimpan di basis data SQLite hanya untuk menyelenggarakan layanan pembelajaran interaktif di dalam platform SkillUp.</p>
        <p style="color:var(--text-muted);">Kami tidak menjual atau membagikan data pribadi pengguna kepada pihak ketiga. Pengguna dapat memperbarui informasi profil dan preferensi bahasa kapan saja melalui halaman profil.</p>
    </div>
</div>
@endsection
