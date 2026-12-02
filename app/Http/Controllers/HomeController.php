<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Contact;
use App\Models\Course;
use App\Models\Lesson;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::withCount(['courses' => fn ($q) => $q->where('is_published', true)])->get();
        $featuredCourses = Course::with('category')
            ->withCount('lessons')
            ->where('is_published', true)
            ->orderByDesc('is_featured')
            ->orderByDesc('students_count')
            ->take(6)
            ->get();

        $stats = [
            'learners' => max(12500, User::where('role', 'student')->count() + 12490),
            'courses' => Course::where('is_published', true)->count(),
            'lessons' => Lesson::count(),
            'satisfaction' => 98,
        ];

        return view('home', compact('categories', 'featuredCourses', 'stats'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function contact(): View
    {
        return view('pages.contact');
    }

    public function storeContact(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:160'],
            'subject' => ['required', 'string', 'max:180'],
            'message' => ['required', 'string', 'min:10', 'max:2000'],
        ]);

        Contact::create($validated);

        return back()->with('success', __('app.contact_sent'));
    }

    public function privacy(): View
    {
        return view('pages.privacy');
    }

    public function leaderboard(): View
    {
        $leaders = User::where('role', 'student')
            ->orderByDesc('xp')
            ->orderByDesc('streak_days')
            ->take(20)
            ->get();

        return view('pages.leaderboard', compact('leaders'));
    }

    public function switchLocale(string $lang): RedirectResponse
    {
        $locale = in_array($lang, ['id', 'en'], true) ? $lang : 'id';
        session(['locale' => $locale]);

        return back()->withCookie(cookie('skillup_locale', $locale, 60 * 24 * 30));
    }
}
