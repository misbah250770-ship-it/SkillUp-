<?php

namespace App\Http\Controllers;

use App\Models\Certificate;
use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Lesson;
use App\Models\LessonProgress;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function dashboard(): View
    {
        $user = auth()->user();
        $user->load(['badges', 'certificates.course', 'bookmarkedCourses.category']);

        $enrollments = Enrollment::with(['course.category', 'course.lessons'])
            ->where('user_id', $user->id)
            ->latest('updated_at')
            ->get();

        $topLeaders = User::where('role', 'student')
            ->orderByDesc('xp')
            ->take(5)
            ->get();

        $continueEnrollment = $enrollments->firstWhere('progress_percent', '<', 100) ?? $enrollments->first();

        return view('student.dashboard', compact('user', 'enrollments', 'topLeaders', 'continueEnrollment'));
    }

    public function profile(): View
    {
        return view('student.profile', ['user' => auth()->user()]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:500'],
            'avatar_preset' => ['nullable', 'string', 'in:avatar-1,avatar-2,avatar-3,avatar-4,avatar-5,avatar-admin'],
            'avatar_file' => ['nullable', 'image', 'max:512'],
        ]);

        $avatar = $user->avatar;
        if ($request->hasFile('avatar_file')) {
            $file = $request->file('avatar_file');
            $mime = $file->getMimeType() ?: 'image/png';
            $avatar = 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($file->getRealPath()));
        } elseif (!empty($validated['avatar_preset'])) {
            $avatar = $validated['avatar_preset'];
        }

        $user->update([
            'name' => $validated['name'],
            'bio' => $validated['bio'] ?? $user->bio,
            'avatar' => $avatar,
        ]);

        return back()->with('success', __('app.profile_updated'));
    }

    public function learn(Course $course, ?Lesson $lesson = null): View|RedirectResponse
    {
        $user = auth()->user();
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress_percent' => 0]
        );

        $course->load(['category', 'modules.lessons', 'quiz']);
        $allLessons = $course->modules->flatMap->lessons->values();

        if ($allLessons->isEmpty()) {
            return redirect()->route('courses.show', $course)
                ->with('error', app()->getLocale() === 'en' ? 'This course has no lessons yet.' : 'Kursus ini belum memiliki materi.');
        }

        $currentLesson = $lesson && $allLessons->contains('id', $lesson->id)
            ? $lesson
            : $allLessons->first();

        $currentIndex = $allLessons->search(fn ($item) => $item->id === $currentLesson->id);
        $prevLesson = $currentIndex > 0 ? $allLessons[$currentIndex - 1] : null;
        $nextLesson = $currentIndex < $allLessons->count() - 1 ? $allLessons[$currentIndex + 1] : null;

        $completedLessonIds = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $allLessons->pluck('id'))
            ->where('is_completed', true)
            ->pluck('lesson_id')
            ->all();

        $currentProgress = LessonProgress::where('user_id', $user->id)
            ->where('lesson_id', $currentLesson->id)
            ->first();

        $certificate = Certificate::where('user_id', $user->id)
            ->where('course_id', $course->id)
            ->first();

        return view('student.learn', compact(
            'course',
            'enrollment',
            'allLessons',
            'currentLesson',
            'prevLesson',
            'nextLesson',
            'completedLessonIds',
            'currentProgress',
            'certificate'
        ));
    }

    public function completeLesson(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $user = auth()->user();
        $progress = LessonProgress::firstOrNew([
            'user_id' => $user->id,
            'lesson_id' => $lesson->id,
        ]);

        $wasCompleted = $progress->is_completed;
        $progress->is_completed = true;
        $progress->completed_at = $progress->completed_at ?? now();
        $progress->save();

        if (!$wasCompleted) {
            $user->addXp($lesson->xp_reward ?: 25);
        }

        $totalLessons = $course->lessons()->count();
        $lessonIds = $course->lessons()->pluck('lessons.id');
        $completedCount = LessonProgress::where('user_id', $user->id)
            ->whereIn('lesson_id', $lessonIds)
            ->where('is_completed', true)
            ->count();

        $percent = $totalLessons > 0 ? (int) round(($completedCount / $totalLessons) * 100) : 0;

        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress_percent' => 0]
        );
        $enrollment->progress_percent = $percent;
        if ($percent >= 100 && !$enrollment->completed_at) {
            $enrollment->completed_at = now();
        }
        $enrollment->save();

        if ($percent >= 100) {
            Certificate::firstOrCreate(
                ['user_id' => $user->id, 'course_id' => $course->id],
                [
                    'certificate_code' => 'SKU-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
                    'issued_at' => now(),
                ]
            );
        }

        return back()->with('success', app()->getLocale() === 'en'
            ? "Lesson completed! Progress: {$percent}%."
            : "Materi ditandai selesai! Progres kursus: {$percent}%.");
    }

    public function saveNote(Request $request, Course $course, Lesson $lesson): RedirectResponse
    {
        $validated = $request->validate([
            'note' => ['nullable', 'string', 'max:5000'],
        ]);

        LessonProgress::updateOrCreate(
            ['user_id' => auth()->id(), 'lesson_id' => $lesson->id],
            ['note' => $validated['note'] ?? '']
        );

        return back()->with('success', app()->getLocale() === 'en' ? 'Note saved.' : 'Catatan tersimpan.');
    }

    public function certificate(Course $course): View|RedirectResponse
    {
        $user = auth()->user();
        $enrollment = Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first();

        if (!$enrollment || $enrollment->progress_percent < 100) {
            return redirect()->route('learn.show', $course)
                ->with('error', __('app.certificate_locked'));
        }

        $certificate = Certificate::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            [
                'certificate_code' => 'SKU-' . now()->format('Y') . '-' . strtoupper(Str::random(5)),
                'issued_at' => now(),
            ]
        );

        return view('student.certificate', compact('course', 'certificate', 'user'));
    }
}
