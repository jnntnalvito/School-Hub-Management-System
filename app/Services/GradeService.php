<?php

namespace App\Services;

use App\Models\Grade;
use App\Models\Student;
use Illuminate\Support\Collection;

class GradeService
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function record(array $data): Grade
    {
        return Grade::create($data + ['graded_at' => now()->toDateString()]);
    }

    /** Simple (unweighted) average for a semester, optionally limited to one subject. */
    public function average(Student $student, string $academicYear, int $semester, ?int $subjectId = null): ?float
    {
        $average = Grade::query()
            ->where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->when($subjectId, fn ($query, $id) => $query->where('subject_id', $id))
            ->avg('score');

        return $average === null ? null : round((float) $average, 2);
    }

    /**
     * One row per subject with the average score.
     *
     * @return Collection<int, array{code: string, subject: string, average: float, count: int}>
     */
    public function reportCard(Student $student, string $academicYear, int $semester): Collection
    {
        return Grade::query()
            ->with('subject')
            ->where('student_id', $student->id)
            ->where('academic_year', $academicYear)
            ->where('semester', $semester)
            ->get()
            ->groupBy('subject_id')
            ->map(fn (Collection $grades) => [
                'code' => $grades->first()->subject->code,
                'subject' => $grades->first()->subject->name,
                'average' => round((float) $grades->avg('score'), 2),
                'count' => $grades->count(),
            ])
            ->sortBy('subject')
            ->values();
    }
}
