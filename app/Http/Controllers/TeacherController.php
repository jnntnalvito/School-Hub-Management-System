<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Schedule;
use App\Models\Teacher;
use App\Services\TeacherService;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeacherController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(private readonly TeacherService $teachers)
    {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'teachers.view' => ['index'],
            'teachers.create' => ['create', 'store'],
            'teachers.update' => ['edit', 'update'],
            'teachers.delete' => ['destroy'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());

        // Admin: every teacher. Student: only the teachers of their own class.
        // Teachers do not get a list of their colleagues.
        abort_if($scope->isTeacher() || $scope->isNone(), 403);

        $classId = $scope->isStudent() ? $scope->student->class_id : null;

        // Subjects each listed teacher teaches in the student's class ("Math, Science").
        $subjectsByTeacher = $scope->isStudent()
            ? Schedule::query()->with('subject')->where('class_id', $classId)->get()
                ->groupBy('teacher_id')
                ->map(fn ($lessons) => $lessons->pluck('subject.name')->unique()->sort()->implode(', '))
            : collect();

        return view('teachers.index', [
            'teachers' => $this->teachers->paginate(
                $request->only('search'),
                15,
                $scope->isStudent() ? ($classId ?? 0) : null,
            ),
            'isStudent' => $scope->isStudent(),
            'subjectsByTeacher' => $subjectsByTeacher,
        ]);
    }

    public function create(): View
    {
        return view('teachers.form', ['teacher' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        $this->teachers->create($request->validate($this->rules()));

        return redirect()->route('teachers.index')->with('status', 'Teacher created successfully.');
    }

    public function edit(Teacher $teacher): View
    {
        return view('teachers.form', ['teacher' => $teacher->load('user')]);
    }

    public function update(Request $request, Teacher $teacher): RedirectResponse
    {
        $this->teachers->update($teacher, $request->validate($this->rules($teacher)));

        return redirect()->route('teachers.index')->with('status', 'Teacher updated successfully.');
    }

    public function destroy(Teacher $teacher): RedirectResponse
    {
        $this->teachers->delete($teacher);

        return redirect()->route('teachers.index')->with('status', 'Teacher deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function rules(?Teacher $teacher = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($teacher?->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'gender' => ['nullable', Rule::in(Gender::values())],
            'employee_number' => ['required', 'string', 'max:30', Rule::unique('teachers', 'employee_number')->ignore($teacher?->id)],
            'specialization' => ['nullable', 'string', 'max:255'],
            'room' => ['nullable', 'string', 'max:50'],
        ];
    }
}
