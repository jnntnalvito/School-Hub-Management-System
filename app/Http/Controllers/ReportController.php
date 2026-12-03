<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Concerns\ChecksPermissions;
use App\Models\Student;
use App\Services\DashboardService;
use App\Services\ReportService;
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

    public function index(): View
    {
        return view('reports.index', [
            'studentOptions' => Student::query()->with('user')->get()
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
        $data = $request->validate([
            'student_id' => ['required', 'exists:students,id'],
            'academic_year' => ['required', 'regex:/^\d{4}\/\d{4}$/'],
            'semester' => ['required', 'in:1,2'],
        ]);

        $student = Student::findOrFail($data['student_id']);

        return $this->reports
            ->reportCardPdf($student, $data['academic_year'], (int) $data['semester'])
            ->download('report-card-'.$student->student_number.'.pdf');
    }
}
