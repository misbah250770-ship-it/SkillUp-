@extends('admin.layout')

@section('admin_heading', 'Kurikulum & Kuis: ' . $course->title)

@section('admin_content')
<div style="margin-bottom:16px;">
    <a href="{{ route('admin.courses.index') }}" class="btn-secondary btn-sm">&larr; {{ __('app.manage_courses') }}</a>
</div>

<div class="grid-2" style="align-items:start;">
    {{-- Modules & Lessons --}}
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">Modul &amp; Pelajaran</h2>
        <form action="{{ route('admin.modules.store', $course) }}" method="POST" style="margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border);">
            @csrf
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:8px;">
                <input type="text" name="title" class="form-control" placeholder="Judul Modul (ID)" required>
                <input type="text" name="title_en" class="form-control" placeholder="Module Title (EN)" required>
            </div>
            <button type="submit" class="btn-primary btn-sm">+ Tambah Modul</button>
        </form>

        @foreach($course->modules as $mod)
            <div style="padding:14px;border-radius:14px;background:var(--surface-soft);margin-bottom:14px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px;">
                    <strong>{{ $mod->title }}</strong>
                    <form action="{{ route('admin.modules.destroy', $mod) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-secondary btn-sm">Hapus Modul</button>
                    </form>
                </div>

                @foreach($mod->lessons as $lesson)
                    <div style="display:flex;justify-content:space-between;align-items:center;padding:8px 10px;border-radius:10px;background:var(--surface);margin-bottom:6px;font-size:0.86rem;">
                        <span>{{ $lesson->title }} ({{ $lesson->duration_minutes }}m)</span>
                        <form action="{{ route('admin.lessons.destroy', $lesson) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" style="border:none;background:none;color:var(--danger);cursor:pointer;font-weight:700;">&times;</button>
                        </form>
                    </div>
                @endforeach

                <form action="{{ route('admin.lessons.store', $mod) }}" method="POST" style="margin-top:10px;">
                    @csrf
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:8px;margin-bottom:6px;">
                        <input type="text" name="title" class="form-control" placeholder="Judul Materi (ID)" required>
                        <input type="text" name="title_en" class="form-control" placeholder="Lesson Title (EN)" required>
                    </div>
                    <div style="display:grid;grid-template-columns:2fr 1fr;gap:8px;margin-bottom:6px;">
                        <input type="text" name="video_url" class="form-control" placeholder="YouTube URL (opsional)">
                        <input type="number" name="duration_minutes" value="12" min="1" class="form-control" required>
                    </div>
                    <textarea name="content" rows="2" class="form-control" placeholder="Konten Materi (ID)" style="margin-bottom:6px;" required></textarea>
                    <textarea name="content_en" rows="2" class="form-control" placeholder="Lesson Content (EN)" style="margin-bottom:8px;" required></textarea>
                    <button type="submit" class="btn-secondary btn-sm">+ Tambah Materi</button>
                </form>
            </div>
        @endforeach
    </div>

    {{-- Quiz Questions --}}
    <div class="card">
        <h2 style="font-size:1.15rem;margin-bottom:14px;">{{ __('app.manage_quizzes') }}</h2>
        @if($course->quiz)
            <form action="{{ route('admin.questions.store', $course->quiz) }}" method="POST" style="margin-bottom:18px;padding-bottom:14px;border-bottom:1px solid var(--border);">
                @csrf
                <div class="form-group"><input type="text" name="question" class="form-control" placeholder="Pertanyaan (ID)" required></div>
                <div class="form-group"><input type="text" name="question_en" class="form-control" placeholder="Question (EN)" required></div>
                <div class="grid-2" style="gap:8px;margin-bottom:8px;">
                    <input type="text" name="option_0" class="form-control" placeholder="Opsi A" required>
                    <input type="text" name="option_1" class="form-control" placeholder="Opsi B" required>
                    <input type="text" name="option_2" class="form-control" placeholder="Opsi C" required>
                    <input type="text" name="option_3" class="form-control" placeholder="Opsi D" required>
                </div>
                <div style="display:flex;gap:8px;margin-bottom:8px;">
                    <select name="correct_index" class="form-control" style="max-width:160px;">
                        <option value="0">Benar: A</option>
                        <option value="1">Benar: B</option>
                        <option value="2">Benar: C</option>
                        <option value="3">Benar: D</option>
                    </select>
                    <input type="text" name="explanation" class="form-control" placeholder="Penjelasan singkat (opsional)">
                </div>
                <button type="submit" class="btn-primary btn-sm">+ Tambah Soal</button>
            </form>

            @foreach($course->quiz->questions as $q)
                <div style="padding:10px 12px;border-radius:12px;background:var(--surface-soft);margin-bottom:8px;display:flex;justify-content:space-between;gap:10px;">
                    <div style="font-size:0.86rem;">
                        <strong>{{ $loop->iteration }}. {{ $q->question }}</strong>
                        <div style="color:var(--mint);font-size:0.8rem;">Benar: {{ $q->options[$q->correct_index] ?? '-' }}</div>
                    </div>
                    <form action="{{ route('admin.questions.destroy', $q) }}" method="POST">
                        @csrf @method('DELETE')
                        <button type="submit" style="border:none;background:none;color:var(--danger);cursor:pointer;font-weight:700;">&times;</button>
                    </form>
                </div>
            @endforeach
        @endif
    </div>
</div>
@endsection
