@extends('admin.layout')

@section('admin_heading', __('app.admin_overview'))

@section('admin_content')
<div class="grid-4" style="margin-bottom:24px;">
    <div class="card">
        <div style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.stats_learners') }}</div>
        <div class="font-heading gradient-text" style="font-size:2rem;font-weight:800;">{{ $stats['students'] }}</div>
    </div>
    <div class="card">
        <div style="font-size:0.84rem;color:var(--text-muted);">Total Kursus</div>
        <div class="font-heading" style="font-size:2rem;font-weight:800;color:var(--primary);">{{ $stats['courses'] }}</div>
    </div>
    <div class="card">
        <div style="font-size:0.84rem;color:var(--text-muted);">Total Pendaftaran</div>
        <div class="font-heading" style="font-size:2rem;font-weight:800;color:var(--mint);">{{ $stats['enrollments'] }}</div>
    </div>
    <div class="card">
        <div style="font-size:0.84rem;color:var(--text-muted);">Sertifikat Terbit</div>
        <div class="font-heading" style="font-size:2rem;font-weight:800;color:#D97706;">{{ $stats['certificates'] }}</div>
    </div>
</div>

<div class="grid-2">
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:16px;">Distribusi Kursus per Kategori</h2>
        <div style="display:flex;flex-direction:column;gap:14px;">
            @php $maxC = max(1, $categoriesChart->max('count')); @endphp
            @foreach($categoriesChart as $bar)
                <div>
                    <div style="display:flex;justify-content:space-between;font-size:0.88rem;margin-bottom:6px;">
                        <strong>{{ $bar['label'] }}</strong>
                        <span>{{ $bar['count'] }} kursus</span>
                    </div>
                    <div class="progress-track">
                        <div style="height:100%;border-radius:9999px;background:{{ $bar['color'] }};width:{{ round(($bar['count'] / $maxC) * 100) }}%;"></div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:16px;">Pendaftaran Terbaru</h2>
        <div class="table-wrap">
            <table class="data-table">
                <thead>
                    <tr><th>Siswa</th><th>Kursus</th><th>Progres</th></tr>
                </thead>
                <tbody>
                    @forelse($recentEnrollments as $enr)
                        <tr>
                            <td>{{ $enr->user->name }}</td>
                            <td>{{ Str::limit($enr->course->title, 28) }}</td>
                            <td><span class="badge badge-mint">{{ $enr->progress_percent }}%</span></td>
                        </tr>
                    @empty
                        <tr><td colspan="3" style="color:var(--text-muted);">Belum ada pendaftaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
