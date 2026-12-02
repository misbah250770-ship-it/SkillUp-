@extends('admin.layout')

@section('admin_heading', __('app.manage_courses'))

@section('admin_content')
<div class="card" style="margin-bottom:24px;">
    <h2 style="font-size:1.15rem;margin-bottom:14px;">Tambah Kursus Baru</h2>
    <form action="{{ route('admin.courses.store') }}" method="POST">
        @csrf
        <div class="grid-2" style="gap:14px;">
            <div class="form-group">
                <label class="form-label">Judul (ID)</label>
                <input type="text" name="title" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Title (EN)</label>
                <input type="text" name="title_en" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Kategori</label>
                <select name="category_id" class="form-control" required>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }} ({{ $cat->name_en }})</option>
                    @endforeach
                </select>
            </div>
            <div class="form-group">
                <label class="form-label">Level &amp; Durasi (Jam)</label>
                <div style="display:flex;gap:10px;">
                    <select name="level" class="form-control" required>
                        <option value="beginner">Pemula / Beginner</option>
                        <option value="intermediate">Menengah / Intermediate</option>
                        <option value="advanced">Lanjutan / Advanced</option>
                    </select>
                    <input type="number" name="duration_hours" value="6" min="1" class="form-control" style="max-width:100px;" required>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Instruktur</label>
                <input type="text" name="instructor_name" value="Tim Instruktur SkillUp" class="form-control" required>
            </div>
            <div class="form-group">
                <label class="form-label">Jabatan Instruktur &amp; Tema Warna</label>
                <div style="display:flex;gap:10px;">
                    <input type="text" name="instructor_title" value="Senior Educator" class="form-control" required>
                    <select name="thumbnail_theme" class="form-control" style="max-width:130px;">
                        @foreach(['violet','indigo','pink','teal','emerald','amber','blue'] as $t)
                            <option value="{{ $t }}">{{ ucfirst($t) }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Deskripsi (ID)</label>
                <textarea name="description" rows="2" class="form-control" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label">Description (EN)</label>
                <textarea name="description_en" rows="2" class="form-control" required></textarea>
            </div>
        </div>
        <div style="display:flex;gap:18px;align-items:center;margin-bottom:14px;">
            <label><input type="checkbox" name="is_published" value="1" checked> Publikasikan di Katalog</label>
            <label><input type="checkbox" name="is_featured" value="1"> Kursus Unggulan</label>
        </div>
        <button type="submit" class="btn-primary btn-sm">{{ __('app.create') }}</button>
    </form>
</div>

<div class="card">
    <h2 style="font-size:1.15rem;margin-bottom:14px;">Daftar Kursus ({{ $courses->count() }})</h2>
    <div class="table-wrap">
        <table class="data-table">
            <thead>
                <tr><th>Judul</th><th>Kategori</th><th>Materi</th><th>Siswa</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody>
                @foreach($courses as $c)
                    <tr>
                        <td><strong>{{ $c->title }}</strong><br><span style="font-size:0.78rem;color:var(--text-muted);">{{ $c->instructor_name }}</span></td>
                        <td>{{ $c->category->name }}</td>
                        <td>{{ $c->lessons_count }}</td>
                        <td>{{ $c->enrollments_count }}</td>
                        <td><span class="badge {{ $c->is_published ? 'badge-mint' : 'badge-amber' }}">{{ $c->is_published ? 'Published' : 'Draft' }}</span></td>
                        <td style="display:flex;gap:6px;flex-wrap:wrap;">
                            <a href="{{ route('admin.courses.curriculum', $c) }}" class="btn-secondary btn-sm">Kurikulum &amp; Kuis</a>
                            <form action="{{ route('admin.courses.destroy', $c) }}" method="POST" onsubmit="return confirm('Hapus kursus ini?');">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-secondary btn-sm">{{ __('app.delete') }}</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
