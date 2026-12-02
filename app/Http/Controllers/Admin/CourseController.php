<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\Module;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(): View
    {
        $courses = Course::with('category')->withCount(['modules', 'lessons', 'enrollments'])->latest()->get();
        $categories = Category::all();

        return view('admin.courses', compact('courses', 'categories'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'description_en' => ['required', 'string', 'max:2000'],
            'instructor_name' => ['required', 'string', 'max:120'],
            'instructor_title' => ['required', 'string', 'max:120'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:200'],
            'thumbnail_theme' => ['required', 'string', 'in:violet,indigo,pink,teal,emerald,amber,blue'],
        ]);

        $slug = Str::slug($validated['title']);
        if (Course::where('slug', $slug)->exists()) {
            $slug .= '-' . random_int(100, 999);
        }

        $course = Course::create([
            ...$validated,
            'slug' => $slug,
            'instructor_title_en' => $validated['instructor_title'],
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published', true),
        ]);

        // Auto-create an empty starter module & quiz so course is immediately usable
        $mod = Module::create([
            'course_id' => $course->id,
            'title' => 'Modul 1: Pengantar',
            'title_en' => 'Module 1: Introduction',
            'sort_order' => 1,
        ]);

        Lesson::create([
            'module_id' => $mod->id,
            'title' => 'Pengenalan ' . $course->title,
            'title_en' => 'Introduction to ' . $course->title_en,
            'slug' => 'intro-' . $course->id,
            'content' => '<p>' . e($course->description) . '</p>',
            'content_en' => '<p>' . e($course->description_en) . '</p>',
            'duration_minutes' => 10,
            'xp_reward' => 25,
            'sort_order' => 1,
        ]);

        Quiz::create([
            'course_id' => $course->id,
            'title' => 'Kuis: ' . $course->title,
            'title_en' => 'Quiz: ' . $course->title_en,
            'time_limit_minutes' => 10,
            'passing_score' => 70,
            'xp_reward' => 100,
        ]);

        return back()->with('success', 'Kursus baru berhasil ditambahkan dan tampil di katalog.');
    }

    public function update(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:2000'],
            'description_en' => ['required', 'string', 'max:2000'],
            'instructor_name' => ['required', 'string', 'max:120'],
            'instructor_title' => ['required', 'string', 'max:120'],
            'level' => ['required', 'in:beginner,intermediate,advanced'],
            'duration_hours' => ['required', 'integer', 'min:1', 'max:200'],
            'thumbnail_theme' => ['required', 'string', 'in:violet,indigo,pink,teal,emerald,amber,blue'],
        ]);

        $course->update([
            ...$validated,
            'instructor_title_en' => $validated['instructor_title'],
            'is_featured' => $request->boolean('is_featured'),
            'is_published' => $request->boolean('is_published'),
        ]);

        return back()->with('success', 'Kursus berhasil diperbarui.');
    }

    public function destroy(Course $course): RedirectResponse
    {
        $course->delete();
        return back()->with('success', 'Kursus berhasil dihapus.');
    }

    public function curriculum(Course $course): View
    {
        $course->load(['modules.lessons', 'quiz.questions']);
        return view('admin.curriculum', compact('course'));
    }

    public function storeModule(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
        ]);

        Module::create([
            'course_id' => $course->id,
            'title' => $validated['title'],
            'title_en' => $validated['title_en'],
            'sort_order' => $course->modules()->count() + 1,
        ]);

        return back()->with('success', 'Modul berhasil ditambahkan.');
    }

    public function destroyModule(Module $module): RedirectResponse
    {
        $module->delete();
        return back()->with('success', 'Modul dihapus.');
    }

    public function storeLesson(Request $request, Module $module): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:160'],
            'title_en' => ['required', 'string', 'max:160'],
            'content' => ['required', 'string'],
            'content_en' => ['required', 'string'],
            'video_url' => ['nullable', 'string', 'max:255'],
            'duration_minutes' => ['required', 'integer', 'min:1', 'max:180'],
        ]);

        Lesson::create([
            'module_id' => $module->id,
            ...$validated,
            'slug' => Str::slug($validated['title_en']) . '-' . random_int(10, 999),
            'xp_reward' => 25,
            'sort_order' => $module->lessons()->count() + 1,
        ]);

        return back()->with('success', 'Pelajaran berhasil ditambahkan.');
    }

    public function destroyLesson(Lesson $lesson): RedirectResponse
    {
        $lesson->delete();
        return back()->with('success', 'Pelajaran dihapus.');
    }

    public function storeQuestion(Request $request, Quiz $quiz): RedirectResponse
    {
        $validated = $request->validate([
            'question' => ['required', 'string'],
            'question_en' => ['required', 'string'],
            'option_0' => ['required', 'string'],
            'option_1' => ['required', 'string'],
            'option_2' => ['required', 'string'],
            'option_3' => ['required', 'string'],
            'correct_index' => ['required', 'integer', 'min:0', 'max:3'],
            'explanation' => ['nullable', 'string'],
        ]);

        $opts = [$validated['option_0'], $validated['option_1'], $validated['option_2'], $validated['option_3']];

        QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => $validated['question'],
            'question_en' => $validated['question_en'],
            'options' => $opts,
            'options_en' => $opts,
            'correct_index' => $validated['correct_index'],
            'explanation' => $validated['explanation'] ?? '',
            'explanation_en' => $validated['explanation'] ?? '',
            'sort_order' => $quiz->questions()->count() + 1,
        ]);

        return back()->with('success', 'Soal kuis berhasil ditambahkan.');
    }

    public function destroyQuestion(QuizQuestion $question): RedirectResponse
    {
        $question->delete();
        return back()->with('success', 'Soal kuis dihapus.');
    }
}
