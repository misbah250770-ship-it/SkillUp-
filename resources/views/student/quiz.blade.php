@extends('layouts.app')

@section('title', $course->quiz->translated('title') . ' — SkillUp')

@section('content')
<div class="container" style="padding:28px 20px;max-width:860px;">
    <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:20px;">
        <div>
            <a href="{{ route('learn.show', $course) }}" style="font-size:0.86rem;color:var(--primary);font-weight:600;">&larr; {{ $course->translated('title') }}</a>
            <h1 style="font-size:1.75rem;margin:4px 0 0;">{{ $course->quiz->translated('title') }}</h1>
        </div>
        <div class="card" style="padding:10px 18px;display:flex;align-items:center;gap:10px;">
            <span style="font-size:0.84rem;color:var(--text-muted);">{{ __('app.quiz_timer') }}:</span>
            <strong id="quiz-timer" style="font-size:1.15rem;color:var(--primary);" data-seconds="{{ $course->quiz->time_limit_minutes * 60 }}">{{ sprintf('%02d:00', $course->quiz->time_limit_minutes) }}</strong>
        </div>
    </div>

    {{-- Immediate Result & Per-Question Feedback --}}
    @if($latestResult)
        <div class="card" style="margin-bottom:24px;border:2px solid {{ $latestResult['passed'] ? 'var(--mint)' : 'var(--amber)' }};">
            <div style="display:flex;flex-wrap:wrap;justify-content:space-between;align-items:center;gap:12px;margin-bottom:14px;">
                <div>
                    <span class="badge {{ $latestResult['passed'] ? 'badge-mint' : 'badge-amber' }}" style="margin-bottom:6px;">
                        {{ $latestResult['passed'] ? __('app.passed') : 'BELUM LULUS' }}
                    </span>
                    <h2 style="font-size:1.5rem;margin:0;">{{ __('app.score') }}: {{ $latestResult['score'] }}% ({{ $latestResult['correct'] }}/{{ $latestResult['total'] }})</h2>
                </div>
                <a href="{{ route('learn.show', $course) }}" class="btn-secondary btn-sm">{{ __('app.back') }}</a>
            </div>

            <div style="display:flex;flex-direction:column;gap:10px;">
                @foreach($course->quiz->questions as $q)
                    @php
                        $fb = $latestResult['feedback'][$q->id] ?? null;
                        $opts = $q->translated('options');
                    @endphp
                    @if($fb)
                        <div style="padding:12px 14px;border-radius:14px;background:var(--surface-soft);border-left:4px solid {{ $fb['is_correct'] ? 'var(--mint)' : 'var(--danger)' }};">
                            <strong style="display:block;font-size:0.92rem;margin-bottom:4px;">{{ $loop->iteration }}. {{ $q->translated('question') }}</strong>
                            <div style="font-size:0.84rem;color:var(--text-muted);">
                                {{ __('app.your_answer') }}: <strong>{{ $opts[$fb['chosen']] ?? '-' }}</strong> &bull;
                                {{ __('app.correct_answer') }}: <strong style="color:var(--mint);">{{ $opts[$fb['correct']] ?? '-' }}</strong>
                            </div>
                            @if($q->translated('explanation'))
                                <div style="font-size:0.82rem;color:var(--primary);margin-top:4px;">{{ $q->translated('explanation') }}</div>
                            @endif
                        </div>
                    @endif
                @endforeach
            </div>
        </div>
    @endif

    {{-- Quiz Form --}}
    <form id="quiz-form" action="{{ route('quiz.submit', $course) }}" method="POST">
        @csrf
        <input type="hidden" name="duration_seconds" id="duration_seconds" value="0">

        <div style="display:flex;flex-direction:column;gap:16px;margin-bottom:22px;">
            @foreach($course->quiz->questions as $q)
                <div class="card">
                    <h2 style="font-size:1.05rem;margin-bottom:12px;">{{ $loop->iteration }}. {{ $q->translated('question') }}</h2>
                    <div style="display:flex;flex-direction:column;gap:8px;">
                        @foreach($q->translated('options') as $idx => $opt)
                            <label style="display:flex;align-items:center;gap:10px;padding:11px 14px;border-radius:12px;background:var(--surface-soft);cursor:pointer;">
                                <input type="radio" name="answers[{{ $q->id }}]" value="{{ $idx }}" required>
                                <span>{{ $opt }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>

        <button type="submit" class="btn-primary">{{ __('app.submit_quiz') }}</button>
    </form>

    {{-- Attempt History --}}
    @if($attempts->isNotEmpty())
        <div class="card" style="margin-top:28px;">
            <h2 style="font-size:1.15rem;margin-bottom:12px;">{{ __('app.attempt_history') }}</h2>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>#</th><th>{{ __('app.score') }}</th><th>{{ __('app.status') }}</th><th>Waktu</th></tr>
                    </thead>
                    <tbody>
                        @foreach($attempts as $att)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td><strong>{{ $att->score }}%</strong> ({{ $att->correct_count }}/{{ $att->total_questions }})</td>
                                <td><span class="badge {{ $att->passed ? 'badge-mint' : 'badge-amber' }}">{{ $att->passed ? __('app.passed') : 'Retry' }}</span></td>
                                <td>{{ $att->created_at->format('d M Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
(() => {
  const timerEl = document.getElementById('quiz-timer');
  const durInput = document.getElementById('duration_seconds');
  const form = document.getElementById('quiz-form');
  if (!timerEl || !form) return;

  const totalSec = parseInt(timerEl.dataset.seconds || '600', 10);
  let left = totalSec;
  let elapsed = 0;

  const tick = setInterval(() => {
    left--;
    elapsed++;
    if (durInput) durInput.value = String(elapsed);
    const m = Math.floor(Math.max(0, left) / 60);
    const s = Math.max(0, left) % 60;
    timerEl.textContent = String(m).padStart(2, '0') + ':' + String(s).padStart(2, '0');
    if (left <= 0) {
      clearInterval(tick);
      form.submit();
    }
  }, 1000);
})();
</script>
@endpush
