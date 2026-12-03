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
        $grades = Grade::query()
            ->with(['student.user', 'student.schoolClass', 'subject', 'teacher.user'])
            ->when($request->input('subject_id'), fn ($query, $id) => $query->where('subject_id', $id))
            ->when($request->input('semester'), fn ($query, $semester) => $query->where('semester', $semester))
            ->when($request->input('academic_year'), fn ($query, $year) => $query->where('academic_year', $year))
            ->when($request->input('search'), function ($query, $search) {
                $query->whereHas('student', function ($student) use ($search) {
                    $student->where('student_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('grades.index', [
            'grades' => $grades,
            'subjectOptions' => Subject::query()->orderBy('name')->pluck('name', 'id')->all(),
        ]);
    }

    public function create(Request $request): View
    {
        return view('grades.form', [
            'studentOptions' => Student::query()->with(['user', 'schoolClass'])->get()
                ->sortBy(fn (Student $student) => $student->user->name)
                ->mapWithKeys(fn (Student $student) => [
                    $student->id => $student->user->name.' ('.$student->student_number.')',
                ])
                ->all(),
            'subjectOptions' => Subject::query()->orderBy('name')->pluck('name', 'id')->all(),
            'teacherOptions' => Teacher::query()->with('user')->get()
                ->sortBy(fn (Teacher $teacher) => $teacher->user->name)
                ->mapWithKeys(fn (Teacher $teacher) => [$teacher->id => $teacher->user->name])
                ->all(),
            'typeOptions' => collect(GradeType::cases())->mapWithKeys(fn (GradeType $type) => [$type->value => $type->name])->all(),
            'needsTeacher' => $request->user()->teacher === null,
            'academicYear' => $this->dashboard->academicYear(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $ownTeacherId = $request->user()->teacher?->id;

        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'subject_id' => ['required', 'exists:subjects,id'],
            'teacher_id' => [$ownTeacherId ? 'nullable' : 'required', 'exists:teachers,id'],
            'type' => ['required', Rule::in(GradeType::values())],
            'score' => ['required', 'numeric', 'between:0,100'],
            'semester' => ['required', 'in:1,2'],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'graded_at' => ['nullable', 'date'],
            'notes' => ['nullable', 'string', 'max:255'],
        ]);

        $data['teacher_id'] = $ownTeacherId ?? $data['teacher_id'];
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
