<?php

namespace App\Services;

use App\Enums\AttendanceStatus;
use App\Models\Attendance;
use App\Models\Schedule;
use App\Models\Student;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class AttendanceService
{
    /**
     * Records (or updates) attendance for one lesson on one date.
     *
     * @param  list<array{student_id: int, status: string|AttendanceStatus, notes?: string|null}>  $records
     * @return Collection<int, Attendance>
     */
    public function record(Schedule $schedule, string $date, array $records, ?User $recorder = null): Collection
    {
        $date = Carbon::parse($date)->toDateString();

        return DB::transaction(function () use ($schedule, $date, $records, $recorder) {
            return collect($records)->map(function (array $record) use ($schedule, $date, $recorder) {
                $status = $record['status'] instanceof AttendanceStatus
                    ? $record['status']
                    : AttendanceStatus::from($record['status']);

                return Attendance::updateOrCreate(
                    [
                        'student_id' => $record['student_id'],
                        'schedule_id' => $schedule->id,
                        'date' => $date,
                    ],
                    [
                        'status' => $status,
                        'notes' => $record['notes'] ?? null,
                        'recorded_by' => $recorder?->id,
                    ],
                );
            });
        });
    }

    /**
     * Counts per status for a student between two dates (inclusive).
     *
     * @return array<string, int>
     */
    public function summaryForStudent(Student $student, string $from, string $to): array
    {
        $counts = $student->attendances()
            ->whereBetween('date', [$from, $to])
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get()
            ->mapWithKeys(fn (Attendance $row) => [$row->status->value => (int) $row->total]);

        $summary = [];
        foreach (AttendanceStatus::cases() as $status) {
            $summary[$status->value] = $counts->get($status->value, 0);
        }

        return $summary;
    }

    /** Percentage of lessons where the student was present or late. */
    public function attendanceRate(Student $student, string $from, string $to): float
    {
        $summary = $this->summaryForStudent($student, $from, $to);
        $total = array_sum($summary);

        if ($total === 0) {
            return 0.0;
        }

        $attended = $summary[AttendanceStatus::Present->value] + $summary[AttendanceStatus::Late->value];

        return round($attended / $total * 100, 2);
    }
}
