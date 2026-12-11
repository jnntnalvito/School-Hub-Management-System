<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Student;
use App\Services\DashboardService;
use App\Services\ReportService;
use App\Support\AccessScope;
use Illuminate\Http\Request;
use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class ReportController extends Controller implements HasMiddleware
{
    use ChecksPermissions;

    public function __construct(
        private readonly ReportService $reports,
        private readonly DashboardService $dashboard,
    ) {
    }

    public static function middleware(): array
    {
        return self::permissions([
            'grades.report' => ['index', 'reportCard'],
        ]);
    }

    public function index(Request $request): View
    {
        $scope = AccessScope::for($request->user());

        // Report cards are for students (their own) and for the admin (any student).
        abort_if($scope->isTeacher() || $scope->isNone(), 403);

        $own = $scope->student; // null for admin

        return view('reports.index', [
            'ownStudent' => $own?->load('user', 'schoolClass'),
            'studentOptions' => $own
                ? []
                : Student::query()->with('user')->get()
                    ->sortBy(fn (Student $student) => $student->user->name)
                    ->mapWithKeys(fn (Student $student) => [
                        $student->id => $student->user->name.' ('.$student->student_number.')',
                    ])
                    ->all(),
            'academicYear' => $this->dashboard->academicYear(),
        ]);
    }

    public function reportCard(Request $request): Response
    {
        $scope = AccessScope::for($request->user());
        abort_if($scope->isTeacher() || $scope->isNone(), 403);

        $data = $request->validate([
            'student_id' => ['nullable', 'exists:students,id'],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'in:1,2'],
        ]);

        // A student can only ever print their own report card, whatever is sent in the request.
        if ($scope->isStudent()) {
            $student = $scope->student;
        } else {
            abort_if(empty($data['student_id']), 422, 'Please choose a student.');
            $student = Student::findOrFail($data['student_id']);
        }

        return $this->reports
            ->reportCardPdf($student, $data['academic_year'], (int) $data['semester'])
            ->download('report-card-'.$student->student_number.'.pdf');
    }
}
