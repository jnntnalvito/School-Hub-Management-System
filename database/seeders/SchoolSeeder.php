<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Enums\DayOfWeek;
use App\Enums\GradeType;
use App\Models\Grade;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\StudentService;
use Illuminate\Database\Seeder;

/**
 * Sample school data for local development.
 */
class SchoolSeeder extends Seeder
{
    private const ACADEMIC_YEAR = '2026/2027';

    public function run(): void
    {
        $teachers = Teacher::query()->orderBy('id')->get();
        abort_if($teachers->count() < 3, 500, 'Run UserSeeder first.');

        [$mathTeacher, $englishTeacher, $scienceTeacher] = [$teachers[0], $teachers[1], $teachers[2]];

        $math = Subject::updateOrCreate(['code' => 'MATH101'], ['name' => 'Mathematics', 'description' => 'Algebra and geometry']);
        $english = Subject::updateOrCreate(['code' => 'ENG101'], ['name' => 'English', 'description' => 'Reading and writing']);
        $science = Subject::updateOrCreate(['code' => 'SCI101'], ['name' => 'Science', 'description' => 'Physics, chemistry and biology']);

        $classA = SchoolClass::updateOrCreate(
            ['name' => '10-A', 'academic_year' => self::ACADEMIC_YEAR],
            ['level' => 10, 'homeroom_teacher_id' => $mathTeacher->id],
        );
        $classB = SchoolClass::updateOrCreate(
            ['name' => '10-B', 'academic_year' => self::ACADEMIC_YEAR],
            ['level' => 10, 'homeroom_teacher_id' => $englishTeacher->id],
        );

        // 11-A is taught by one teacher only (Alice), so the other teachers must not see its students.
        $classC = SchoolClass::updateOrCreate(
            ['name' => '11-A', 'academic_year' => self::ACADEMIC_YEAR],
            ['level' => 11, 'homeroom_teacher_id' => $mathTeacher->id],
        );

        $lessons = [
            [$classA, $math, $mathTeacher, DayOfWeek::Monday, '07:30:00', '09:00:00', 'Room 101'],
            [$classA, $english, $englishTeacher, DayOfWeek::Tuesday, '07:30:00', '09:00:00', 'Room 102'],
            [$classA, $science, $scienceTeacher, DayOfWeek::Wednesday, '09:15:00', '10:45:00', 'Lab 1'],
            [$classB, $english, $englishTeacher, DayOfWeek::Monday, '07:30:00', '09:00:00', 'Room 102'],
            [$classB, $math, $mathTeacher, DayOfWeek::Tuesday, '09:15:00', '10:45:00', 'Room 101'],
            [$classB, $science, $scienceTeacher, DayOfWeek::Thursday, '07:30:00', '09:00:00', 'Lab 1'],
            [$classC, $math, $mathTeacher, DayOfWeek::Thursday, '09:15:00', '10:45:00', 'Room 101'],
            [$classC, $math, $mathTeacher, DayOfWeek::Friday, '07:30:00', '09:00:00', 'Room 101'],
        ];

        foreach ($lessons as [$class, $subject, $teacher, $day, $start, $end, $room]) {
            Schedule::updateOrCreate(
                ['class_id' => $class->id, 'day_of_week' => $day->value, 'start_time' => $start],
                ['subject_id' => $subject->id, 'teacher_id' => $teacher->id, 'end_time' => $end, 'room' => $room],
            );
        }

        $this->seedStudents($classA, $classB, $classC);
        $this->seedGrades();
        $this->seedAttendance($classA, $mathTeacher);
    }

    private function seedStudents(SchoolClass $classA, SchoolClass $classB, SchoolClass $classC): void
    {
        $students = [
            ['Emma Wilson', 'emma.wilson@schoolhub.test', 'female', 'S-1001', $classA->id, '2010-03-14'],
            ['Liam Brown', 'liam.brown@schoolhub.test', 'male', 'S-1002', $classA->id, '2010-07-02'],
            ['Olivia Taylor', 'olivia.taylor@schoolhub.test', 'female', 'S-1003', $classA->id, '2010-11-21'],
            ['Noah Anderson', 'noah.anderson@schoolhub.test', 'male', 'S-1004', $classB->id, '2010-01-30'],
            ['Sophia Martin', 'sophia.martin@schoolhub.test', 'female', 'S-1005', $classB->id, '2010-09-09'],
            ['Mia Clark', 'mia.clark@schoolhub.test', 'female', 'S-1006', $classC->id, '2009-04-18'],
            ['Ethan Lewis', 'ethan.lewis@schoolhub.test', 'male', 'S-1007', $classC->id, '2009-12-03'],
        ];

        $service = app(StudentService::class);
        $password = env('SEED_DEFAULT_PASSWORD', 'password');

        foreach ($students as [$name, $email, $gender, $number, $classId, $birthDate]) {
            if (User::where('email', $email)->exists()) {
                continue;
            }

            $student = $service->create([
                'name' => $name,
                'email' => $email,
                'password' => $password,
                'gender' => $gender,
                'student_number' => $number,
                'class_id' => $classId,
                'birth_date' => $birthDate,
            ]);

            $student->user->forceFill(['email_verified_at' => now()])->save();
        }
    }

    /** One midterm and one final grade per student, for every subject their class is taught. */
    private function seedGrades(): void
    {
        if (Grade::query()->exists()) {
            return;
        }

        $assignments = Schedule::query()->get()->unique(fn (Schedule $lesson) => $lesson->class_id.'-'.$lesson->subject_id);

        foreach ($assignments as $lesson) {
            foreach (Student::query()->where('class_id', $lesson->class_id)->get() as $student) {
                foreach ([GradeType::Midterm, GradeType::Final] as $type) {
                    Grade::create([
                        'student_id' => $student->id,
                        'subject_id' => $lesson->subject_id,
                        'teacher_id' => $lesson->teacher_id,
                        'type' => $type,
                        'score' => mt_rand(6000, 10000) / 100,
                        'semester' => 1,
                        'academic_year' => self::ACADEMIC_YEAR,
                        'graded_at' => now()->toDateString(),
                    ]);
                }
            }
        }
    }

    private function seedAttendance(SchoolClass $class, Teacher $teacher): void
    {
        $schedule = Schedule::query()->where('class_id', $class->id)->orderBy('id')->first();

        if (! $schedule || $schedule->attendances()->exists()) {
            return;
        }

        $records = $class->students()->pluck('id')->map(fn (int $id) => [
            'student_id' => $id,
            'status' => AttendanceStatus::Present,
        ])->all();

        app(AttendanceService::class)->record($schedule, now()->toDateString(), $records, $teacher->user);
    }
}
