<?php

namespace App\Services;

use App\Models\Schedule;

class ScheduleService
{
    /**
     * Returns an error message when the class or the teacher already has a lesson
     * that overlaps with the given time slot, otherwise null.
     *
     * @param  array<string, mixed>  $data  Needs class_id, teacher_id, day_of_week, start_time, end_time (H:i)
     */
    public function findConflict(array $data): ?string
    {
        $start = $data['start_time'].':00';
        $end = $data['end_time'].':00';

        $clash = Schedule::query()
            ->with(['schoolClass', 'subject'])
            ->where('day_of_week', $data['day_of_week'])
            ->where('start_time', '<', $end)
            ->where('end_time', '>', $start)
            ->where(function ($query) use ($data) {
                $query->where('class_id', $data['class_id'])
                    ->orWhere('teacher_id', $data['teacher_id']);
            })
            ->first();

        if (! $clash) {
            return null;
        }

        $who = (int) $clash->class_id === (int) $data['class_id'] ? 'This class' : 'This teacher';

        return "{$who} already has a lesson at that time ({$clash->label}).";
    }

    /** @param  array<string, mixed>  $data */
    public function create(array $data): Schedule
    {
        return Schedule::create([
            'class_id' => $data['class_id'],
            'subject_id' => $data['subject_id'],
            'teacher_id' => $data['teacher_id'],
            'day_of_week' => $data['day_of_week'],
            'start_time' => $data['start_time'].':00',
            'end_time' => $data['end_time'].':00',
            'room' => $data['room'] ?? null,
        ]);
    }
}
