<?php

namespace App\Services;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf;
use Barryvdh\DomPDF\PDF as DomPdf;

class ReportService
{
    public function __construct(private readonly GradeService $grades)
    {
    }

    public function reportCardPdf(Student $student, string $academicYear, int $semester): DomPdf
    {
        $student->loadMissing(['user', 'schoolClass']);

        $rows = $this->grades->reportCard($student, $academicYear, $semester);

        return Pdf::loadView('reports.report-card', [
            'student' => $student,
            'rows' => $rows,
            'overall' => $rows->isEmpty() ? null : round($rows->avg('average'), 2),
            'academicYear' => $academicYear,
            'semester' => $semester,
        ])->setPaper('a4');
    }
}
