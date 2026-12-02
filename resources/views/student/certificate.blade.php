@extends('layouts.app')

@section('title', 'Certificate — ' . $course->translated('title'))

@section('content')
<div class="container" style="padding:32px 20px;max-width:960px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;">
        <div>
            <a href="{{ route('dashboard') }}" style="font-size:0.86rem;color:var(--primary);font-weight:600;">&larr; {{ __('app.dashboard') }}</a>
            <h1 style="font-size:1.75rem;margin:4px 0 0;">Sertifikat Kelulusan SkillUp</h1>
        </div>
        <div style="display:flex;gap:10px;">
            <button type="button" id="download-cert" class="btn-primary btn-sm">Unduh PNG</button>
            <button type="button" onclick="window.print()" class="btn-secondary btn-sm">Cetak / PDF</button>
        </div>
    </div>

    <div class="card" style="padding:18px;text-align:center;">
        <canvas id="cert-canvas" width="1200" height="800" style="width:100%;height:auto;border-radius:16px;border:1px solid var(--border);"></canvas>
    </div>
</div>
@endsection

@push('scripts')
<script>
(() => {
  const canvas = document.getElementById('cert-canvas');
  if (!canvas) return;
  const ctx = canvas.getContext('2d');

  // Background
  ctx.fillStyle = '#FAFAFC';
  ctx.fillRect(0, 0, 1200, 800);

  // Gradient Border Frame
  const grad = ctx.createLinearGradient(0, 0, 1200, 800);
  grad.addColorStop(0, '#6D5DF6');
  grad.addColorStop(1, '#A78BFA');
  ctx.strokeStyle = grad;
  ctx.lineWidth = 18;
  ctx.strokeRect(24, 24, 1152, 752);

  ctx.strokeStyle = 'rgba(16, 185, 129, 0.45)';
  ctx.lineWidth = 3;
  ctx.strokeRect(46, 46, 1108, 708);

  // Header Brand
  ctx.fillStyle = '#6D5DF6';
  ctx.font = '800 34px "Plus Jakarta Sans", sans-serif';
  ctx.textAlign = 'center';
  ctx.fillText('SKILLUP', 600, 128);

  ctx.fillStyle = '#5C5E78';
  ctx.font = '600 18px Inter, sans-serif';
  ctx.fillText('PORTAL EDUKASI INTERAKTIF BERBASIS WEB', 600, 162);

  // Title
  ctx.fillStyle = '#1B1B2F';
  ctx.font = '800 52px "Plus Jakarta Sans", sans-serif';
  ctx.fillText('SERTIFIKAT KELULUSAN', 600, 255);

  ctx.fillStyle = '#5C5E78';
  ctx.font = '500 22px Inter, sans-serif';
  ctx.fillText('Diberikan dengan bangga kepada:', 600, 318);

  // Student Name
  ctx.fillStyle = '#6D5DF6';
  ctx.font = '800 50px "Plus Jakarta Sans", sans-serif';
  ctx.fillText(@json($user->name), 600, 392);

  ctx.fillStyle = '#5C5E78';
  ctx.font = '500 22px Inter, sans-serif';
  ctx.fillText('Telah menyelesaikan seluruh materi dan evaluasi pada kursus:', 600, 455);

  // Course Title
  ctx.fillStyle = '#1B1B2F';
  ctx.font = '700 32px "Plus Jakarta Sans", sans-serif';
  ctx.fillText(@json($course->translated('title')), 600, 515);

  // Footer info
  ctx.textAlign = 'left';
  ctx.fillStyle = '#5C5E78';
  ctx.font = '600 18px Inter, sans-serif';
  ctx.fillText('Kode Sertifikat: ' + @json($certificate->certificate_code), 110, 675);
  ctx.fillText('Tanggal Terbit: ' + @json($certificate->issued_at->format('d M Y')), 110, 706);

  ctx.textAlign = 'right';
  ctx.fillStyle = '#1B1B2F';
  ctx.font = '700 20px "Plus Jakarta Sans", sans-serif';
  ctx.fillText(@json($course->instructor_name), 1090, 675);
  ctx.fillStyle = '#5C5E78';
  ctx.font = '500 16px Inter, sans-serif';
  ctx.fillText('Instruktur Kursus • SkillUp', 1090, 706);

  const btn = document.getElementById('download-cert');
  if (btn) {
    btn.addEventListener('click', () => {
      const a = document.createElement('a');
      a.download = 'Sertifikat-SkillUp-' + @json($certificate->certificate_code) + '.png';
      a.href = canvas.toDataURL('image/png');
      a.click();
    });
  }
})();
</script>
@endpush
