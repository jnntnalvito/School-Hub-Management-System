<?php

namespace App\Http\Controllers;

use App\Enums\GradeType;
use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Grade;
use App\Models\Student;
use App\Models\Subject;
use App\Models\Teacher;
use App\Services\DashboardService;
use App\Services\GradeService;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class GradeController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(
        private readonly GradeService $grades,
        private readonly DashboardService $dashboard,
    ) {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'grades.view' => ['index'],
            'grades.create' => ['create', 'store'],
            'grades.delete' => ['destroy'],
        ]);
    }

    public function index(Request $request): View
    {
        $user = $request->user();
        $scope = AccessScope::for($user);
        abort_if($scope->isNone(), 403);

        $grades = Grade::query()
            ->visibleTo($user) // admin: all | teacher: own subject + own classes | student: own grades
            ->with(['student.user', 'student.schoolClass', 'subject', 'teacher.user'])
            ->when($request->input('subject_id'), fn ($query, $id) => $query->where('subject_id', $id))
            ->when($request->input('semester'), fn ($query, $semester) => $query->where('semester', $semester))
            ->when($request->input('academic_year'), fn ($query, $year) => $query->where('academic_year', $year))
            ->when(! $scope->isStudent() && $request->input('search'), function ($query) use ($request) {
                $search = $request->input('search');

                $query->whereHas('student', function ($student) use ($search) {
                    $student->where(function ($student) use ($search) {
                        $student->where('student_number', 'like', "%{$search}%")
                            ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                    });
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('grades.index', [
            'grades' => $grades,
            'subjectOptions' => Subject::query()
                ->when($scope->teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'isStudent' => $scope->isStudent(),
        ]);
    }

    public function create(Request $request): View
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isStudent() || $scope->isNone(), 403);

        return view('grades.form', [
            // A teacher can only pick students from the classes they teach and the subjects they teach.
            'studentOptions' => Student::query()
                ->with(['user', 'schoolClass'])
                ->when($scope->teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
                ->get()
                ->sortBy(fn (Student $student) => $student->user->name)
                ->mapWithKeys(fn (Student $student) => [
                    $student->id => $student->user->name.' ('.$student->student_number.')',
                ])
                ->all(),
            'subjectOptions' => Subject::query()
                ->when($scope->teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
                ->orderBy('name')
                ->pluck('name', 'id')
                ->all(),
            'teacherOptions' => Teacher::query()->with('user')->get()
                ->sortBy(fn (Teacher $teacher) => $teacher->user->name)
                ->mapWithKeys(fn (Teacher $teacher) => [$teacher->id => $teacher->user->name])
                ->all(),
            'typeOptions' => collect(GradeType::cases())->mapWithKeys(fn (GradeType $type) => [$type->value => $type->name])->all(),
            'needsTeacher' => $scope->isAll(),
            'academicYear' => $this->dashboard->academicYear(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isStudent() || $scope->isNone(), 403);

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => [$scope->isTeacher() ? 'nullable' : 'required', 'exists:teachers,id'],
            'type' => ['required', Rule::in(GradeType::values())],
            'score' => ['required', 'numeric', 'between:0,100'],
            'semester' => ['required', 'in:1,2'],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'graded_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        if ($scope->isTeacher()) {
            // Server-side check: the form options can be bypassed, this cannot.
            $student = Student::findOrFail($data['student_id']);

            if (! $scope->teacher->teaches($student->class_id, (int) $data['subject_id'])) {
                return back()
                    ->withInput()
                    ->withErrors(['student_id' => 'You can only enter grades for students and subjects you teach.']);
            }

            $data['teacher_id'] = $scope->teacher->id;
        }

        $data['graded_at'] = $data['graded_at'] ?? now()->toDateString();

        $this->grades->record($data);

        return redirect()->route('grades.index')->with('status', 'Grade saved.');
    }

    public function destroy(Grade $grade): RedirectResponse
    {
        $grade->delete();

        return redirect()->route('grades.index')->with('status', 'Grade deleted.');
    }
}
