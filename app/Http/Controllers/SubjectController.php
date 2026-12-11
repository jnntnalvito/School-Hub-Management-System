<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Subject;
use App\Models\Teacher;
use App\Support\AccessScope;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class SubjectController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public static function middleware(): array
    {
        return self::permissions([
            'subjects.view' => ['index'],
            'subjects.create' => ['create', 'store'],
            'subjects.update' => ['edit', 'update'],
            'subjects.delete' => ['destroy'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isStudent() || $scope->isNone(), 403);

        return view('subjects.index', [
            'subjects' => Subject::query()
                ->when($scope->teacher, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
                ->orderBy('name')
                ->paginate(15),
        ]);
    }

    public function create(): View
    {
        return view('subjects.form', ['subject' => null]);
    }

    public function store(Request $request): RedirectResponse
    {
        Subject::create($request->validate($this->rules()));

        return redirect()->route('subjects.index')->with('status', 'Subject created successfully.');
    }

    public function edit(Subject $subject): View
    {
        return view('subjects.form', ['subject' => $subject]);
    }

    public function update(Request $request, Subject $subject): RedirectResponse
    {
        $subject->update($request->validate($this->rules($subject)));

        return redirect()->route('subjects.index')->with('status', 'Subject updated successfully.');
    }

    public function destroy(Subject $subject): RedirectResponse
    {
        $subject->delete();

        return redirect()->route('subjects.index')->with('status', 'Subject deleted successfully.');
    }

    /** @return array<string, mixed> */
    private function rules(?Subject $subject = null): array
    {
        return [
            'code' => ['required', 'string', 'max:20', Rule::unique('subjects', 'code')->ignore($subject?->id)],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
        ];
    }
}
