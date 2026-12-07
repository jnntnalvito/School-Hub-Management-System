<?php

namespace App\Services;

use Illuminate\Support\Collection;

/**
 * Sample notifications (static for now).
 *
 * TODO: replace with Laravel database notifications later, e.g.
 *   $user->notifications()->latest()->get()   (php artisan make:notifications-table)
 * Keep the same array keys (id, type, title, body, time, read) and the views keep working.
 */
class NotificationService
{
    /** @return Collection<int, array{id: int, type: string, title: string, body: string, time: \Carbon\Carbon, read: bool}> */
    public function all(): Collection
    {
        return collect([
            ['id' => 1, 'type' => 'announcement', 'title' => 'New announcement posted', 'body' => 'Parent-teacher meetings: booking is now open.', 'time' => now()->subMinutes(10), 'read' => false],
            ['id' => 2, 'type' => 'grade', 'title' => 'Your grade has been updated', 'body' => 'A new Mathematics midterm score was added.', 'time' => now()->subHours(2), 'read' => false],
            ['id' => 3, 'type' => 'schedule', 'title' => 'Schedule changed', 'body' => 'Science moved to Wednesday 09:15 in Lab 1.', 'time' => now()->subHours(5), 'read' => false],
            ['id' => 4, 'type' => 'attendance', 'title' => 'Attendance recorded', 'body' => 'You were marked present for English.', 'time' => now()->subDay(), 'read' => true],
            ['id' => 5, 'type' => 'event', 'title' => 'Upcoming event: Science fair', 'body' => 'Tomorrow, 9:00 AM at the main auditorium.', 'time' => now()->subDays(2), 'read' => true],
            ['id' => 6, 'type' => 'announcement', 'title' => 'Library opening hours', 'body' => 'The library now stays open until 5 PM on weekdays.', 'time' => now()->subDays(4), 'read' => true],
        ]);
    }

    /** @return Collection<int, array<string, mixed>> */
    public function recent(int $limit = 5): Collection
    {
        return $this->all()->take($limit)->values();
    }

    public function unreadCount(): int
    {
        return $this->all()->where('read', false)->count();
    }
}
