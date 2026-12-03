<?php

namespace App\Services;

use App\Models\Announcement;
use App\Models\SchoolEvent;
use App\Models\Student;
use App\Models\Teacher;
use App\Support\SmoothChart;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DashboardService
{
    /** @return array<string, mixed> */
    public function summary(): array
    {
        $today = Carbon::today();

        $rateNow = $this->attendanceRate($today->copy()->subDays(6), $today);
        $ratePrevious = $this->attendanceRate($today->copy()->subDays(13), $today->copy()->subDays(7));

        return [
            'stats' => [
                'students' => [
                    'total' => Student::count(),
                    'delta' => Student::where('created_at', '>=', now()->subDays(30))->count(),
                ],
                'teachers' => [
                    'total' => Teacher::count(),
                    'delta' => Teacher::where('created_at', '>=', now()->subDays(30))->count(),
                ],
                'attendance' => [
                    'rate' => $rateNow,
                    'delta' => ($rateNow !== null && $ratePrevious !== null) ? round($rateNow - $ratePrevious, 1) : null,
                ],
                'events' => [
                    'upcoming' => SchoolEvent::where('starts_at', '>=', now())->count(),
                    'this_week' => SchoolEvent::whereBetween('starts_at', [now(), now()->endOfWeek()])->count(),
                    'month' => now()->format('F'),
                ],
            ],
            'chart' => $this->attendanceChart($today->copy()->subDays(6), $today),
            'announcements' => Announcement::query()->latest('published_at')->limit(3)->get(),
            'events' => SchoolEvent::query()
                ->whereBetween('starts_at', [now()->startOfDay(), now()->addDays(7)->endOfDay()])
                ->orderBy('starts_at')
                ->limit(3)
                ->get(),
        ];
    }

    /** Academic years start in July, e.g. 2026/2027. */
    public function academicYear(): string
    {
        $year = now()->year;

        return now()->month >= 7 ? $year.'/'.($year + 1) : ($year - 1).'/'.$year;
    }

    /** Percentage of attendance records marked present or late in the period. */
    public function attendanceRate(Carbon $from, Carbon $to): ?float
    {
        $row = DB::table('attendances')
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS attended, COUNT(*) AS total")
            ->first();

        if (! $row || (int) $row->total === 0) {
            return null;
        }

        return round((int) $row->attended / (int) $row->total * 100, 1);
    }

    /** @return array<string, mixed> */
    public function attendanceChart(Carbon $from, Carbon $to): array
    {
        $rows = DB::table('attendances')
            ->whereBetween('date', [$from->toDateString(), $to->toDateString()])
            ->selectRaw("date, SUM(CASE WHEN status IN ('present', 'late') THEN 1 ELSE 0 END) AS attended, COUNT(*) AS total")
            ->groupBy('date')
            ->get()
            ->keyBy(fn ($row) => substr((string) $row->date, 0, 10));

        $days = [];
        for ($day = $from->copy(); $day->lte($to); $day->addDay()) {
            $row = $rows->get($day->toDateString());

            $days[] = [
                'label' => $day->format('M d'),
                'rate' => ($row && (int) $row->total > 0) ? round((int) $row->attended / (int) $row->total * 100, 1) : null,
            ];
        }

        return SmoothChart::build($days);
    }
}
