<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Course;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SkillUpTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_public_pages_and_bilingual_switching_work(): void
    {
        $this->get('/')->assertOk()->assertSee('SkillUp');
        $this->get('/courses')->assertOk();
        $this->get('/leaderboard')->assertOk();
        $this->get('/about')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/privacy')->assertOk();

        // Switch to EN and verify English copy appears
        $this->get('/locale/en')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Interactive Web-Based Education Portal')->assertSee('Real Skills');

        // Switch back to ID
        $this->get('/locale/id')->assertRedirect();
        $this->get('/')->assertOk()->assertSee('Portal Edukasi Interaktif Berbasis Web')->assertSee('Skill Nyata');

        // 404 page
        $this->get('/halaman-tidak-ada-xyz')->assertStatus(404);
    }

    public function test_contact_form_saves_message(): void
    {
        $response = $this->post('/contact', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Katalog',
            'message' => 'Apakah kursus ini gratis selamanya?',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('contacts', [
            'email' => 'budi@example.com',
            'subject' => 'Pertanyaan Katalog',
        ]);
    }

    public function test_student_registration_learning_quiz_and_certificate_flow(): void
    {
        $reg = $this->post('/register', [
            'name' => 'Test Pelajar',
            'email' => 'pelajar.baru@skillup.test',
            'password' => 'Secret12345',
            'password_confirmation' => 'Secret12345',
        ]);
        $reg->assertRedirect('/dashboard');
        $this->assertAuthenticated();

        $course = Course::with(['lessons', 'quiz.questions'])->where('is_published', true)->firstOrFail();

        // Course detail & enroll
        $this->get(route('courses.show', $course))->assertOk();
        $this->post(route('courses.enroll', $course))->assertRedirect(route('learn.show', $course));
        $this->post(route('courses.bookmark', $course))->assertRedirect();

        // Complete all lessons
        foreach ($course->lessons as $lesson) {
            $this->get(route('learn.show', [$course, $lesson]))->assertOk();
            $this->post(route('learn.note', [$course, $lesson]), ['notes' => 'Catatan penting'])->assertRedirect();
            $this->post(route('learn.complete', [$course, $lesson]))->assertRedirect();
        }

        // Take quiz & pass
        $this->get(route('quiz.show', $course))->assertOk();
        $answers = [];
        foreach ($course->quiz->questions as $q) {
            $answers[$q->id] = $q->correct_index;
        }
        $this->post(route('quiz.submit', $course), [
            'answers' => $answers,
            'duration_seconds' => 45,
        ])->assertRedirect(route('quiz.show', $course));

        // Certificate available at 100%
        $this->get(route('certificate.show', $course))->assertOk()->assertSee('Test Pelajar');
    }

    public function test_admin_login_and_course_creation_appears_in_catalog(): void
    {
        // Student cannot access admin
        $student = User::where('email', 'siswa@skillup.test')->firstOrFail();
        $this->actingAs($student)->get('/admin')->assertRedirect(route('admin.login'));

        auth()->logout();

        // Admin logs in via /admin/login
        $this->get('/admin/login')->assertOk();
        $this->post('/admin/login', [
            'email' => 'admin@skillup.test',
            'password' => 'Admin12345',
        ])->assertRedirect('/admin');

        $this->get('/admin')->assertOk();
        $this->get('/admin/courses')->assertOk();
        $this->get('/admin/categories')->assertOk();
        $this->get('/admin/users')->assertOk();
        $this->get('/admin/moderation')->assertOk();

        $cat = Category::firstOrFail();
        $this->post('/admin/courses', [
            'category_id' => $cat->id,
            'title' => 'Arsitektur Cloud Praktis',
            'title_en' => 'Practical Cloud Architecture',
            'description' => 'Pelajari arsitektur cloud modern dari dasar.',
            'description_en' => 'Learn modern cloud architecture from scratch.',
            'instructor_name' => 'Raka Wijaya',
            'instructor_title' => 'Cloud Architect',
            'level' => 'intermediate',
            'duration_hours' => 6,
            'thumbnail_theme' => 'indigo',
            'is_published' => 1,
        ])->assertRedirect();

        $this->get('/courses')->assertOk()->assertSee('Arsitektur Cloud Praktis');
    }
}
