<?php

namespace Database\Seeders;

use App\Enums\AttendanceStatus;
use App\Models\Announcement;
use App\Models\Attendance;
use App\Models\SchoolClass;
use App\Models\SchoolEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

/**
 * Demo data for the dashboard: announcements, upcoming events and a week of attendance history.
 * Run after SchoolSeeder (classes, schedules and students must exist).
 */
class DashboardDemoSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::where('email', 'admin@schoolhub.test')->first();

        $this->seedAnnouncements($admin);
        $this->seedEvents($admin);
        $this->seedAttendanceHistory($admin);
    }

    private function seedAnnouncements(?User $admin): void
    {
        if (Announcement::query()->exists()) {
            return;
        }

        $items = [
            ['Parent-teacher meetings', 'Booking is now open for the end-of-term meetings.', 'administration', now()->subHours(2)],
            ['Exam schedule', 'The updated timetable is ready to view.', 'academics', now()->subHours(4)],
            ['A greener campus starts with us', 'Join our campus clean-up this Friday.', 'student affairs', now()->subDay()],
            ['Library opening hours', 'The library now stays open until 5 PM on weekdays.', 'administration', now()->subDays(3)],
        ];

        foreach ($items as [$title, $body, $category, $publishedAt]) {
            Announcement::create([
                'title' => $title,
                'body' => $body,
                'category' => $category,
                'published_at' => $publishedAt,
                'created_by' => $admin?->id,
            ]);
        }
    }

    private function seedEvents(?User $admin): void
    {
        if (SchoolEvent::query()->exists()) {
            return;
        }

        $items = [
            ['Science fair', 'Main auditorium', 'academics', 1, '09:00', '12:00'],
            ['Staff development workshop', 'Conference room', 'teachers', 2, '14:00', '16:00'],
            ['Campus clean-up', 'School grounds', 'community', 3, '10:00', '11:30'],
            ['Sports day', 'Main field', 'community', 10, '08:00', '15:00'],
        ];

        foreach ($items as [$title, $location, $category, $inDays, $start, $end]) {
            $day = now()->addDays($inDays)->toDateString();

            SchoolEvent::create([
                'title' => $title,
                'location' => $location,
                'category' => $category,
                'starts_at' => "{$day} {$start}:00",
                'ends_at' => "{$day} {$end}:00",
                'created_by' => $admin?->id,
            ]);
        }
    }

    private function seedAttendanceHistory(?User $admin): void
    {
        $classes = SchoolClass::query()->with(['students', 'schedules'])->get();

        foreach ($classes as $class) {
            foreach ($class->schedules as $schedule) {
                foreach (range(1, 8) as $daysAgo) {
                    $date = now()->subDays($daysAgo)->toDateString();

                    foreach ($class->students as $student) {
                        Attendance::updateOrCreate(
                            ['student_id' => $student->id, 'schedule_id' => $schedule->id, 'date' => $date],
                            ['status' => $this->randomStatus(), 'recorded_by' => $admin?->id],
                        );
                    }
                }
            }
        }
    }

    /** Roughly 94% of records are present or late, like a real school. */
    private function randomStatus(): AttendanceStatus
    {
        $roll = mt_rand(1, 100);

        return match (true) {
            $roll <= 88 => AttendanceStatus::Present,
            $roll <= 94 => AttendanceStatus::Late,
            $roll <= 96 => AttendanceStatus::Sick,
            $roll <= 98 => AttendanceStatus::Excused,
            default => AttendanceStatus::Absent,
        };
    }
}
