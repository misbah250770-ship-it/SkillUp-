<?php

use App\Http\Controllers\Admin\CategoryController as AdminCategoryController;
use App\Http\Controllers\Admin\CourseController as AdminCourseController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\ModerationController as AdminModerationController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\StudentController;
use Illuminate\Support\Facades\Route;

// Language switch
Route::get('/locale/{lang}', [HomeController::class, 'switchLocale'])->name('locale.switch');

// Public Pages
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/about', [HomeController::class, 'about'])->name('about');
Route::get('/contact', [HomeController::class, 'contact'])->name('contact');
Route::post('/contact', [HomeController::class, 'storeContact'])->name('contact.store');
Route::get('/privacy', [HomeController::class, 'privacy'])->name('privacy');
Route::get('/leaderboard', [HomeController::class, 'leaderboard'])->name('leaderboard');

// Course Catalog & Detail
Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/{course:slug}', [CourseController::class, 'show'])->name('courses.show');

// Auth Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'resetPassword'])->name('password.reset');

    Route::get('/admin/login', [AuthController::class, 'showAdminLogin'])->name('admin.login');
    Route::post('/admin/login', [AuthController::class, 'adminLogin'])->name('admin.login.post');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Student Authenticated Routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/profile', [StudentController::class, 'profile'])->name('profile');
    Route::put('/profile', [StudentController::class, 'updateProfile'])->name('profile.update');

    Route::post('/courses/{course:slug}/enroll', [CourseController::class, 'enroll'])->name('courses.enroll');
    Route::post('/courses/{course:slug}/bookmark', [CourseController::class, 'toggleBookmark'])->name('courses.bookmark');
    Route::post('/courses/{course:slug}/reviews', [CourseController::class, 'storeReview'])->name('courses.reviews.store');
    Route::post('/courses/{course:slug}/discussions', [CourseController::class, 'storeDiscussion'])->name('courses.discussions.store');

    Route::get('/learn/{course:slug}/{lesson?}', [StudentController::class, 'learn'])->name('learn.show');
    Route::post('/learn/{course:slug}/{lesson}/complete', [StudentController::class, 'completeLesson'])->name('learn.complete');
    Route::post('/learn/{course:slug}/{lesson}/note', [StudentController::class, 'saveNote'])->name('learn.note');

    Route::get('/courses/{course:slug}/quiz', [QuizController::class, 'show'])->name('quiz.show');
    Route::post('/courses/{course:slug}/quiz', [QuizController::class, 'submit'])->name('quiz.submit');

    Route::get('/courses/{course:slug}/certificate', [StudentController::class, 'certificate'])->name('certificate.show');
});

// Admin Portal Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'admin'])->group(function () {
    Route::get('/', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::get('/categories', [AdminCategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [AdminCategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [AdminCategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminCategoryController::class, 'destroy'])->name('categories.destroy');

    Route::get('/courses', [AdminCourseController::class, 'index'])->name('courses.index');
    Route::post('/courses', [AdminCourseController::class, 'store'])->name('courses.store');
    Route::put('/courses/{course}', [AdminCourseController::class, 'update'])->name('courses.update');
    Route::delete('/courses/{course}', [AdminCourseController::class, 'destroy'])->name('courses.destroy');

    Route::get('/courses/{course}/curriculum', [AdminCourseController::class, 'curriculum'])->name('courses.curriculum');
    Route::post('/courses/{course}/modules', [AdminCourseController::class, 'storeModule'])->name('modules.store');
    Route::delete('/modules/{module}', [AdminCourseController::class, 'destroyModule'])->name('modules.destroy');
    Route::post('/modules/{module}/lessons', [AdminCourseController::class, 'storeLesson'])->name('lessons.store');
    Route::delete('/lessons/{lesson}', [AdminCourseController::class, 'destroyLesson'])->name('lessons.destroy');
    Route::post('/quizzes/{quiz}/questions', [AdminCourseController::class, 'storeQuestion'])->name('questions.store');
    Route::delete('/questions/{question}', [AdminCourseController::class, 'destroyQuestion'])->name('questions.destroy');

    Route::get('/users', [AdminUserController::class, 'index'])->name('users.index');
    Route::post('/users', [AdminUserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}/role', [AdminUserController::class, 'updateRole'])->name('users.role');
    Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])->name('users.destroy');

    Route::get('/moderation', [AdminModerationController::class, 'index'])->name('moderation.index');
    Route::post('/reviews/{review}/toggle', [AdminModerationController::class, 'toggleReview'])->name('reviews.toggle');
    Route::delete('/reviews/{review}', [AdminModerationController::class, 'destroyReview'])->name('reviews.destroy');
    Route::post('/discussions/{discussion}/toggle', [AdminModerationController::class, 'toggleDiscussion'])->name('discussions.toggle');
    Route::post('/discussions/{discussion}/resolve', [AdminModerationController::class, 'resolveDiscussion'])->name('discussions.resolve');
    Route::delete('/discussions/{discussion}', [AdminModerationController::class, 'destroyDiscussion'])->name('discussions.destroy');
    Route::post('/contacts/{contact}/read', [AdminModerationController::class, 'markContactRead'])->name('contacts.read');
});
