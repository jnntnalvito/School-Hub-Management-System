<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use App\Services\StudentService;
use Database\Seeders\RolePermissionSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentManagementTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
        $this->seed(RolePermissionSeeder::class);
    }

    private function admin(): User
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        return $user;
    }

    public function test_the_service_creates_a_student_with_an_account_and_role(): void
    {
        $student = app(StudentService::class)->create([
            'name' => 'Test Student',
            'email' => 'test.student@schoolhub.test',
            'student_number' => 'S-9001',
        ]);

        $this->assertDatabaseHas('students', ['student_number' => 'S-9001']);
        $this->assertTrue($student->user->hasRole('student'));
    }

    public function test_an_admin_can_create_a_student(): void
    {
        $this->actingAs($this->admin())
            ->post('/students', [
                'name' => 'Jane Doe',
                'email' => 'jane@example.com',
                'student_number' => 'S-2001',
            ])
            ->assertRedirect('/students');

        $this->assertDatabaseHas('students', ['student_number' => 'S-2001']);
    }

    public function test_the_student_number_must_be_unique(): void
    {
        app(StudentService::class)->create([
            'name' => 'First', 'email' => 'first@example.com', 'student_number' => 'S-3001',
        ]);

        $this->actingAs($this->admin())
            ->post('/students', ['name' => 'Second', 'email' => 'second@example.com', 'student_number' => 'S-3001'])
            ->assertSessionHasErrors('student_number');
    }

    public function test_a_student_cannot_open_the_students_page(): void
    {
        $user = User::factory()->create();
        $user->assignRole('student');

        $this->actingAs($user)->get('/students')->assertForbidden();
    }

    public function test_an_admin_can_delete_a_student(): void
    {
        $student = app(StudentService::class)->create([
            'name' => 'Delete Me', 'email' => 'delete@example.com', 'student_number' => 'S-4001',
        ]);

        $this->actingAs($this->admin())->delete('/students/'.$student->id)->assertRedirect('/students');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
        $this->assertSame(0, Student::count());
    }
}
