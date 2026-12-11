<?php

namespace App\Http\Controllers;

use App\Enums\DayOfWeek;
use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Schedule;
use App\Models\SchoolClass;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\ScheduleService;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ScheduleController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(private readonly ScheduleService $schedules)
    {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'schedules.view' => ['index'],
            'schedules.create' => ['create', 'store'],
            'schedules.delete' => ['destroy'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isNone(), 403);

        $schedules = Schedule::query()
            ->with(['schoolClass', 'subject', 'teacher.user'])
            // admin: optional class filter | teacher: own lessons | student: own class only
            ->when($scope->isAll() && $request->input('class_id'), fn ($query) => $query->where('class_id', $request->input('class_id')))
            ->when($scope->isTeacher(), fn ($query) => $query->forTeacher($scope->teacher))
            ->when($scope->isStudent(), fn ($query) => $query->forClass($scope->student->class_id))
            ->orderBy('class_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->paginate(20)
            ->withQueryString();

        return view('schedules.index', [
            'schedules' => $schedules,
            'classOptions' => $scope->isAll() ? $this->classOptions() : [],
            'canFilterByClass' => $scope->isAll(),
            'viewerType' => $scope->type,
        ]);
    }

    public function create(): View
    {
        return view('schedules.form', [
            'classOptions' => $this->classOptions(),
            'subjectOptions' => Subject::query()->orderBy('name')->pluck('name', 'id')->all(),
            'teacherOptions' => Teacher::query()->with('user')->get()
                ->sortBy(fn (Teacher $teacher) => $teacher->user->name)
                ->mapWithKeys(fn (Teacher $teacher) => [$teacher->id => $teacher->user->name])
                ->all(),
            'dayOptions' => collect(DayOfWeek::cases())->mapWithKeys(fn (DayOfWeek $day) => [$day->value => $day->name])->all(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'class_id' => ['required', 'exists:classes,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => ['required', 'exists:teachers,id'],
            'day_of_week' => ['required', Rule::in(DayOfWeek::values())],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'room' => ['nullable', 'string', 'max:50'],
        ]);

        if ($conflict = $this->schedules->findConflict($data)) {
            return back()->withInput()->withErrors(['start_time' => $conflict]);
        }

        $this->schedules->create($data);

        return redirect()->route('schedules.index')->with('status', 'Schedule created successfully.');
    }

    public function destroy(Schedule $schedule): RedirectResponse
    {
        $schedule->delete();

        return redirect()->route('schedules.index')->with('status', 'Schedule deleted successfully.');
    }

    /** @return array<int, string> */
    private function classOptions(): array
    {
        return SchoolClass::query()->orderBy('name')->get()
            ->mapWithKeys(fn (SchoolClass $class) => [$class->id => $class->name.' ('.$class->academic_year.')'])
            ->all();
    }
}
