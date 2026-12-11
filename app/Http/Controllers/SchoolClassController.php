<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\SchoolClass;
use App\Models\Teacher;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SchoolClassController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public static function middleware(): array
    {
        return self::permissions([
            'classes.view' => ['index'],
            'classes.create' => ['create', 'store'],
            'classes.update' => ['edit', 'update'],
            'classes.delete' => ['destroy'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isStudent() || $scope->isNone(), 403);

        return view('classes.index', [
            'classes' => SchoolClass::query()
                ->when($scope->teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
                ->with('homeroomTeacher.user')
                ->withCount('students')
                ->orderBy('academic_year', 'desc')
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('classes.form', ['schoolClass' => null, 'teacherOptions' => $this->teacherOptions()]);
    }

    public function store(Request $request): RedirectResponse
    {
        SchoolClass::create($request->validate($this->rules($request)));

        return redirect()->route('classes.index')->with('status', 'Class created successfully.');
    }

    public function edit(SchoolClass $schoolClass): View
    {
        return view('classes.form', ['schoolClass' => $schoolClass, 'teacherOptions' => $this->teacherOptions()]);
    }

    public function update(Request $request, SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->update($request->validate($this->rules($request, $schoolClass)));

        return redirect()->route('classes.index')->with('status', 'Class updated successfully.');
    }

    public function destroy(SchoolClass $schoolClass): RedirectResponse
    {
        $schoolClass->delete();

        return redirect()->route('classes.index')->with('status', 'Class deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function rules(Request $request, ?SchoolClass $schoolClass = null): array
    {
        return [
            'name' => [
                'required', 'string', 'max:50',
                Rule::unique('classes', 'name')
                    ->where('academic_year', $request->input('academic_year'))
                    ->ignore($schoolClass?->id),
            ],
            'level' => ['required', 'integer', 'between:1,12'],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'homeroom_teacher_id' => ['nullable', 'exists:teachers,id'],
        ];
    }

    /** @return array<int, string> */
    private function teacherOptions(): array
    {
        return Teacher::query()->with('user')->get()
            ->sortBy(fn (Teacher $teacher) => $teacher->user->name)
            ->mapWithKeys(fn (Teacher $teacher) => [$teacher->id => $teacher->user->name])
            ->all();
    }
}
