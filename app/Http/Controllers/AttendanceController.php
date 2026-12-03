<?php

namespace App\Http\Controllers;

use App\Enums\AttendanceStatus;
use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use App\Services\AttendanceService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class AttendanceController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(private readonly AttendanceService $attendance)
    {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'attendances.view' => ['index'],
            'attendances.record' => ['store'],
        ]);
    }

    public function index(Request $request): View
    {
        $schedules = Schedule::query()
            ->with(['schoolClass', 'subject'])
            ->when($this->teacherIdFor($request->user()), fn ($query, $teacherId) => $query->where('teacher_id', $teacherId))
            ->orderBy('class_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get();

        $selected = null;
        $students = collect();
        $existing = collect();
        $date = $request->input('date', now()->toDateString());

        if ($request->filled('schedule_id')) {
            $request->validate([
                'schedule_id' => ['exists:schedules,id'],
                'date' => ['required', 'date'],
            ]);

            $selected = $schedules->firstWhere('id', (int) $request->input('schedule_id'));
            abort_if($selected === null, 403, 'You cannot record attendance for this lesson.');

            $students = $selected->schoolClass->students()->with('user')->get()
                ->sortBy(fn (Student $student) => $student->user->name)
                ->values();

            $existing = Attendance::query()
                ->where('schedule_id', $selected->id)
                ->whereDate('date', $date)
                ->get()
                ->keyBy('student_id');
        }

        return view('attendances.index', [
            'schedules' => $schedules,
            'selected' => $selected,
            'students' => $students,
            'existing' => $existing,
            'date' => $date,
            'statuses' => AttendanceStatus::cases(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'schedule_id' => ['required', 'exists:schedules,id'],
            'date' => ['required', 'date'],
            'records' => ['required', 'array', 'min:1'],
            'records.*.student_id' => ['required', 'exists:students,id'],
            'records.*.status' => ['required', Rule::in(AttendanceStatus::values())],
            'records.*.notes' => ['nullable', 'string', 'max:255'],
        ]);

        $schedule = Schedule::findOrFail($data['schedule_id']);

        $teacherId = $this->teacherIdFor($request->user());
        abort_if($teacherId !== null && (int) $schedule->teacher_id !== (int) $teacherId, 403, 'You cannot record attendance for this lesson.');

        // Only students that really belong to the class of this lesson are accepted.
        $allowed = Student::query()->where('class_id', $schedule->class_id)->pluck('id')->all();
        $records = array_values(array_filter(
            $data['records'],
            fn (array $record) => in_array((int) $record['student_id'], $allowed, true),
        ));

        $this->attendance->record($schedule, $data['date'], $records, $request->user());

        return redirect()
            ->route('attendances.index', ['schedule_id' => $schedule->id, 'date' => $data['date']])
            ->with('status', 'Attendance saved.');
    }

    /** Teachers may only work with their own lessons; admins see everything (null = no restriction). */
    private function teacherIdFor(User $user): ?int
    {
        if ($user->hasRole('admin')) {
            return null;
        }

        return $user->teacher?->id;
    }
}
