<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Certificate;
use App\Models\Contact;
use App\Models\Course;
use App\Models\Discussion;
use App\Models\Enrollment;
use App\Models\QuizAttempt;
use App\Models\Review;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $stats = [
            'students' => User::where('role', 'student')->count(),
            'courses' => Course::count(),
            'enrollments' => Enrollment::count(),
            'certificates' => Certificate::count(),
            'quiz_attempts' => QuizAttempt::count(),
            'unread_contacts' => Contact::where('is_read', false)->count(),
        ];

        $categoriesChart = Category::withCount('courses')->get()->map(fn ($c) => [
            'label' => $c->translated('name'),
            'count' => $c->courses_count,
            'color' => $c->color,
        ]);

        $recentEnrollments = Enrollment::with(['user', 'course'])
            ->latest()
            ->take(6)
            ->get();

        $recentUsers = User::latest()->take(5)->get();

        return view('admin.dashboard', compact('stats', 'categoriesChart', 'recentEnrollments', 'recentUsers'));
    }
}
