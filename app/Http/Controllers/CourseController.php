<?php

namespace App\Http\Controllers;

use App\Models\Bookmark;
use App\Models\Category;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CourseController extends Controller
{
    public function index(Request $request): View
    {
        $categories = Category::withCount(['courses' => fn ($q) => $q->where('is_published', true)])->get();

        $query = Course::with('category')
            ->withCount('lessons')
            ->where('is_published', true);

        if ($search = trim((string) $request->query('q', ''))) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('title_en', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('description_en', 'like', "%{$search}%")
                    ->orWhere('instructor_name', 'like', "%{$search}%");
            });
        }

        if ($catSlug = $request->query('category')) {
            $query->whereHas('category', fn ($q) => $q->where('slug', $catSlug));
        }

        if ($level = $request->query('level')) {
            if (in_array($level, ['beginner', 'intermediate', 'advanced'], true)) {
                $query->where('level', $level);
            }
        }

        $sort = $request->query('sort', 'popular');
        match ($sort) {
            'rating' => $query->orderByDesc('rating'),
            'newest' => $query->latest(),
            'title' => $query->orderBy(app()->getLocale() === 'en' ? 'title_en' : 'title'),
            default => $query->orderByDesc('students_count'),
        };

        $courses = $query->paginate(9)->withQueryString();

        $bookmarkedIds = auth()->check()
            ? auth()->user()->bookmarks()->pluck('course_id')->all()
            : [];

        return view('courses.index', compact('courses', 'categories', 'bookmarkedIds', 'sort'));
    }

    public function show(Course $course): View
    {
        if (!$course->is_published && (!auth()->check() || !auth()->user()->isAdmin())) {
            abort(404);
        }

        $course->load([
            'category',
            'modules.lessons',
            'quiz.questions',
            'reviews.user',
            'discussions.user',
            'discussions.replies.user',
        ]);

        $user = auth()->user();
        $enrollment = $user ? Enrollment::where('user_id', $user->id)->where('course_id', $course->id)->first() : null;
        $isBookmarked = $user ? Bookmark::where('user_id', $user->id)->where('course_id', $course->id)->exists() : false;

        return view('courses.show', compact('course', 'enrollment', 'isBookmarked'));
    }

    public function enroll(Course $course): RedirectResponse
    {
        $user = auth()->user();
        $enrollment = Enrollment::firstOrCreate(
            ['user_id' => $user->id, 'course_id' => $course->id],
            ['progress_percent' => 0]
        );

        if ($enrollment->wasRecentlyCreated) {
            $course->increment('students_count');
            $user->addXp(20);
        }

        return redirect()->route('learn.show', $course)->with('success', app()->getLocale() === 'en' ? 'Successfully enrolled! Enjoy learning.' : 'Berhasil mendaftar kursus! Selamat belajar.');
    }

    public function toggleBookmark(Course $course): RedirectResponse
    {
        $user = auth()->user();
        $existing = Bookmark::where('user_id', $user->id)->where('course_id', $course->id)->first();

        if ($existing) {
            $existing->delete();
        } else {
            Bookmark::create(['user_id' => $user->id, 'course_id' => $course->id]);
        }

        return back();
    }

    public function storeReview(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Review::updateOrCreate(
            ['user_id' => auth()->id(), 'course_id' => $course->id],
            [
                'rating' => $validated['rating'],
                'comment' => $validated['comment'],
                'is_approved' => true,
            ]
        );

        $avg = Review::where('course_id', $course->id)->where('is_approved', true)->avg('rating');
        if ($avg) {
            $course->update(['rating' => round($avg, 2)]);
        }

        return back()->with('success', app()->getLocale() === 'en' ? 'Thank you for your review!' : 'Terima kasih atas ulasan Anda!');
    }

    public function storeDiscussion(Request $request, Course $course): RedirectResponse
    {
        $validated = $request->validate([
            'parent_id' => ['nullable', 'exists:discussions,id'],
            'title' => ['nullable', 'string', 'max:180'],
            'body' => ['required', 'string', 'min:3', 'max:2000'],
        ]);

        if (empty($validated['parent_id']) && empty($validated['title'])) {
            $validated['title'] = mb_substr($validated['body'], 0, 70);
        }

        Discussion::create([
            'course_id' => $course->id,
            'user_id' => auth()->id(),
            'parent_id' => $validated['parent_id'] ?? null,
            'title' => $validated['title'] ?? null,
            'body' => $validated['body'],
        ]);

        return back()->with('success', app()->getLocale() === 'en' ? 'Discussion posted!' : 'Diskusi berhasil dikirim!');
    }
}
