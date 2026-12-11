<?php

namespace Tests\Feature;

use App\Models\Announcement;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Role based data access:
 *   class 10-A: Mathematics by Teacher One, student "Alpha Student"
 *   class 11-A: Physics by Teacher Two,     student "Omega Student"
 */
class AccessControlTest extends TestCase
{
    use RefreshDatabase;

    private SchoolClass $classA;
    private SchoolClass $classC;
    private Subject $math;
    private Subject $physics;
    private Teacher $teacherOne;
    private Teacher $teacherTwo;
    private Student $alpha;
    private Student $omega;
    private User $adminUser;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);

        $this->classA = SchoolClass::create(['name' => '10-A', 'level' => 10, 'academic_year' => '2026/2027']);
        $this->classC = SchoolClass::create(['name' => '11-A', 'level' => 11, 'academic_year' => '2026/2027']);
        $this->math = Subject::create(['code' => 'MATH', 'name' => 'Mathematics']);
        $this->physics = Subject::create(['code' => 'PHYS', 'name' => 'Physics']);

        $this->teacherOne = $this->makeTeacher('Teacher One', 'T-1');
        $this->teacherTwo = $this->makeTeacher('Teacher Two', 'T-2');
        $this->alpha = $this->makeStudent('Alpha Student', 'S-1', $this->classA);
        $this->omega = $this->makeStudent('Omega Student', 'S-2', $this->classC);

        $this->lesson($this->classA, $this->math, $this->teacherOne);
        $this->lesson($this->classC, $this->physics, $this->teacherTwo);

        $this->adminUser = User::factory()->create();
        $this->adminUser->assignRole('admin');
    }

    private function makeTeacher(string $name, string $number): Teacher
    {
        $user = User::factory()->create(['name' => $name]);
        $user->assignRole('teacher');

        return Teacher::create(['user_id' => $user->id, 'employee_number' => $number]);
    }

    private function makeStudent(string $name, string $number, SchoolClass $class): Student
    {
        $user = User::factory()->create(['name' => $name]);
        $user->assignRole('student');

        return Student::create(['user_id' => $user->id, 'class_id' => $class->id, 'student_number' => $number]);
    }

    private function lesson(SchoolClass $class, Subject $subject, Teacher $teacher): Schedule
    {
        return Schedule::create([
            'class_id' => $class->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'day_of_week' => 'monday',
            'start_time' => '07:30:00',
            'end_time' => '09:00:00',
        ]);
    }

    private function grade(Student $student, Subject $subject, Teacher $teacher, float $score): Grade
    {
        return Grade::create([
            'student_id' => $student->id,
            'subject_id' => $subject->id,
            'teacher_id' => $teacher->id,
            'type' => 'midterm',
            'score' => $score,
            'semester' => 1,
            'academic_year' => '2026/2027',
        ]);
    }

    // ---------------- Teacher ----------------

    public function test_a_teacher_only_sees_students_of_the_classes_they_teach(): void
    {
        $this->actingAs($this->teacherOne->user)
            ->get('/students')
            ->assertOk()
            ->assertSee('Alpha Student')
            ->assertDontSee('Omega Student');
    }

    public function test_a_teacher_only_sees_their_own_classes_and_subjects(): void
    {
        $this->actingAs($this->teacherOne->user)->get('/classes')
            ->assertOk()->assertSee('10-A')->assertDontSee('11-A');

        $this->actingAs($this->teacherOne->user)->get('/subjects')
            ->assertOk()->assertSee('Mathematics')->assertDontSee('Physics');
    }

    public function test_a_teacher_only_sees_their_own_schedule(): void
    {
        $this->actingAs($this->teacherOne->user)->get('/schedules')
            ->assertOk()->assertSee('Mathematics')->assertDontSee('Physics');
    }

    public function test_a_teacher_cannot_open_the_teachers_list_or_reports(): void
    {
        $this->actingAs($this->teacherOne->user)->get('/teachers')->assertForbidden();
        $this->actingAs($this->teacherOne->user)->get('/reports')->assertForbidden();
    }

    public function test_the_teachers_and_reports_menus_are_hidden_for_a_teacher(): void
    {
        $this->actingAs($this->teacherOne->user)->get('/dashboard')
            ->assertOk()
            ->assertDontSee(route('teachers.index'))
            ->assertDontSee(route('reports.index'))
            ->assertSee(route('students.index'));
    }

    public function test_a_teacher_only_sees_grades_of_their_own_classes_and_subjects(): void
    {
        $this->grade($this->alpha, $this->math, $this->teacherOne, 91);
        $this->grade($this->omega, $this->physics, $this->teacherTwo, 55.5);

        $this->actingAs($this->teacherOne->user)->get('/grades')
            ->assertOk()->assertSee('91.00')->assertDontSee('55.50');
    }

    public function test_a_teacher_cannot_enter_a_grade_for_a_student_they_do_not_teach(): void
    {
        $payload = [
            'student_id' => $this->omega->id,
            'subject_id' => $this->math->id,
            'type' => 'midterm',
            'score' => 80,
            'semester' => 1,
            'academic_year' => '2026/2027',
        ];

        $this->actingAs($this->teacherOne->user)->post('/grades', $payload)
            ->assertSessionHasErrors('student_id');

        $this->assertDatabaseCount('grades', 0);
    }

    public function test_a_teacher_can_enter_a_grade_for_a_student_they_teach(): void
    {
        $this->actingAs($this->teacherOne->user)->post('/grades', [
            'student_id' => $this->alpha->id,
            'subject_id' => $this->math->id,
            'type' => 'quiz',
            'score' => 88,
            'semester' => 1,
            'academic_year' => '2026/2027',
        ])->assertRedirect('/grades');

        $this->assertDatabaseHas('grades', [
            'student_id' => $this->alpha->id,
            'teacher_id' => $this->teacherOne->id,
        ]);
    }

    // ---------------- Student ----------------

    public function test_a_student_only_sees_their_own_grades(): void
    {
        $this->grade($this->alpha, $this->math, $this->teacherOne, 91);
        $this->grade($this->omega, $this->physics, $this->teacherTwo, 55.5);

        $this->actingAs($this->alpha->user)->get('/grades')
            ->assertOk()->assertSee('91.00')->assertDontSee('55.50');
    }

    public function test_a_student_only_sees_the_schedule_of_their_own_class(): void
    {
        $this->actingAs($this->alpha->user)->get('/schedules')
            ->assertOk()->assertSee('Mathematics')->assertDontSee('Physics');
    }

    public function test_a_student_only_sees_the_teachers_of_their_own_class(): void
    {
        $this->actingAs($this->alpha->user)->get('/teachers')
            ->assertOk()->assertSee('Teacher One')->assertDontSee('Teacher Two');
    }

    public function test_a_student_cannot_open_student_class_or_subject_lists(): void
    {
        foreach (['/students', '/classes', '/subjects', '/attendances'] as $url) {
            $this->actingAs($this->alpha->user)->get($url)->assertForbidden();
        }
    }

    public function test_the_report_page_of_a_student_shows_only_themselves(): void
    {
        $this->actingAs($this->alpha->user)->get('/reports')
            ->assertOk()->assertSee('Alpha Student')->assertDontSee('Omega Student');
    }

    // ---------------- Admin ----------------

    public function test_an_admin_still_sees_everything(): void
    {
        $this->actingAs($this->adminUser)->get('/students')
            ->assertOk()->assertSee('Alpha Student')->assertSee('Omega Student');

        $this->actingAs($this->adminUser)->get('/teachers')
            ->assertOk()->assertSee('Teacher One')->assertSee('Teacher Two');
    }

    // ---------------- Information Hub ----------------

    public function test_the_information_hub_shows_announcements_and_events_in_tabs(): void
    {
        Announcement::create(['title' => 'Exam timetable ready', 'body' => 'See the schedule.', 'category' => 'academics']);
        SchoolEvent::create(['title' => 'Science fair day', 'category' => 'academics', 'starts_at' => now()->addDays(2)]);

        $this->actingAs($this->alpha->user)->get('/information')
            ->assertOk()->assertSee('Exam timetable ready')->assertDontSee('Science fair day');

        $this->actingAs($this->alpha->user)->get('/information?tab=events')
            ->assertOk()->assertSee('Science fair day')->assertDontSee('Exam timetable ready');
    }

    public function test_the_old_announcement_and_event_lists_redirect_to_the_hub(): void
    {
        $this->actingAs($this->adminUser)->get('/announcements')
            ->assertRedirect(route('information.index', ['tab' => 'announcements']));

        $this->actingAs($this->adminUser)->get('/events')
            ->assertRedirect(route('information.index', ['tab' => 'events']));
    }
}
