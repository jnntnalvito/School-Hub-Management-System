<?php

namespace App\Http\Controllers;

use App\Enums\Gender;
use App\Exports\StudentsExport;
use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Imports\StudentsImport;
use App\Models\SchoolClass;
use App\Models\Student;
use App\Models\Teacher;
use App\Services\StudentService;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Maatwebsite\Excel\Facades\Excel;
use Maatwebsite\Excel\Validators\ValidationException as ImportValidationException;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(private readonly StudentService $students)
    {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'students.view' => ['index'],
            'students.create' => ['create', 'store'],
            'students.update' => ['edit', 'update'],
            'students.delete' => ['destroy'],
            'students.import' => ['import'],
            'students.export' => ['export'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());

        // Admin sees everyone, a teacher only the students of the classes they teach.
        abort_if($scope->isStudent() || $scope->isNone(), 403);

        return view('students.index', [
            'students' => $this->students->paginate($request->only(['search', 'class_id']), 15, $scope->teacher),
            'classOptions' => $this->classOptions($scope->teacher),
        ]);
    }

    public function create(): View
    {
        return view('students.form', ['student' => null, 'classOptions' => $this->classOptions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate($this->rules());

        $this->students->create($data);

        return redirect()->route('students.index')->with('status', 'Student created successfully.');
    }

    public function edit(Student $student): View
    {
        return view('students.form', [
            'student' => $student->load('user'),
            'classOptions' => $this->classOptions(),
        ]);
    }

    public function update(Request $request, Student $student): RedirectResponse
    {
        $data = $request->validate($this->rules($student));

        $this->students->update($student, $data);

        return redirect()->route('students.index')->with('status', 'Student updated successfully.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $this->students->delete($student);

        return redirect()->route('students.index')->with('status', 'Student deleted successfully.');
    }

    public function export(): BinaryFileResponse
    {
        return Excel::download(new StudentsExport, 'students.xlsx');
    }

    public function import(Request $request): RedirectResponse
    {
        $request->validate(['file' => ['required', 'file', 'mimes:xlsx,xls,csv']]);

        try {
            Excel::import(new StudentsImport($this->students), $request->file('file'));
        } catch (ImportValidationException $exception) {
            $messages = collect($exception->failures())
                ->map(fn ($failure) => 'Row '.$failure->row().': '.implode(', ', $failure->errors()))
                ->all();

            return back()->withErrors(['file' => $messages]);
        }

        return back()->with('status', 'Students imported successfully.');
    }

    /** @return array<string, mixed> */
    private function rules(?Student $student = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($student?->user_id)],
            'password' => ['nullable', 'string', 'min:8'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:1000'],
            'gender' => ['nullable', Rule::in(Gender::values())],
            'student_number' => ['required', 'string', 'max:30', Rule::unique('students', 'student_number')->ignore($student?->id)],
            'class_id' => ['nullable', 'exists:classes,id'],
            'birth_date' => ['nullable', 'date', 'before:today'],
        ];
    }

    /** @return array<int, string> */
    private function classOptions(?Teacher $teacher = null): array
    {
        return SchoolClass::query()
            ->when($teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
            ->orderBy('name')->get()
            ->mapWithKeys(fn (SchoolClass $class) => [$class->id => $class->name.' ('.$class->academic_year.')'])
            ->all();
    }
}
