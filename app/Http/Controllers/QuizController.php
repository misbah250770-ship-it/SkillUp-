<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QuizController extends Controller
{
    public function show(Course $course): View|RedirectResponse
    {
        $course->load('quiz.questions');
        if (!$course->quiz) {
            return redirect()->route('courses.show', $course)
                ->with('error', app()->getLocale() === 'en' ? 'Quiz is not available for this course yet.' : 'Kuis belum tersedia untuk kursus ini.');
        }

        $user = auth()->user();
        Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress_percent' => 0]
        );

        $attempts = QuizAttempt::where('quiz_id', $course->quiz->id)
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $latestResult = session('quiz_result');

        return view('student.quiz', compact('course', 'attempts', 'latestResult'));
    }

    public function submit(Request $request, Course $course): RedirectResponse
    {
        $course->load('quiz.questions');
        $quiz = $course->quiz;
        if (!$quiz) {
            abort(404);
        }

        $validated = $request->validate([
            'answers' => ['required', 'array'],
            'answers.*' => ['integer', 'min:0', 'max:10'],
            'duration_seconds' => ['nullable', 'integer', 'min:0', 'max:7200'],
        ]);

        $questions = $quiz->questions;
        $total = $questions->count();
        $correct = 0;
        $feedback = [];

        foreach ($questions as $q) {
            $chosen = isset($validated['answers'][$q->id]) ? (int) $validated['answers'][$q->id] : -1;
            $isCorrect = $chosen === (int) $q->correct_index;
            if ($isCorrect) {
                $correct++;
            }
            $feedback[$q->id] = [
                'chosen' => $chosen,
                'correct' => (int) $q->correct_index,
                'is_correct' => $isCorrect,
            ];
        }

        $score = $total > 0 ? (int) round(($correct / $total) * 100) : 0;
        $passed = $score >= $quiz->passing_score;

        $attempt = QuizAttempt::create([
            'quiz_id' => $quiz->id,
            'user_id' => auth()->id(),
            'score' => $score,
            'correct_count' => $correct,
            'total_questions' => $total,
            'passed' => $passed,
            'answers' => $validated['answers'],
            'duration_seconds' => (int) ($validated['duration_seconds'] ?? 0),
        ]);

        if ($passed) {
            auth()->user()->addXp($quiz->xp_reward ?: 100);
        }

        return redirect()->route('quiz.show', $course)->with('quiz_result', [
            'attempt_id' => $attempt->id,
            'score' => $score,
            'correct' => $correct,
            'total' => $total,
            'passed' => $passed,
            'feedback' => $feedback,
        ]);
    }
}
