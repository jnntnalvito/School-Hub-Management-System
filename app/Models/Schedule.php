<?php

namespace App\Models;

use App\Enums\DayOfWeek;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Schedule extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'class_id',
        'subject_id',
        'teacher_id',
        'day_of_week',
        'start_time',
        'end_time',
        'room',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'day_of_week' => DayOfWeek::class,
        ];
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    /** Human readable text, e.g. "10-A · Mathematics · Monday 07:30-09:00". */
    public function getLabelAttribute(): string
    {
        return sprintf(
            '%s · %s · %s %s-%s',
            $this->schoolClass?->name,
            $this->subject?->name,
            $this->day_of_week->name,
            substr((string) $this->start_time, 0, 5),
            substr((string) $this->end_time, 0, 5),
        );
    }

    public function scopeForTeacher(Builder $query, Teacher $teacher): Builder
    {
        return $query->where('teacher_id', $teacher->id);
    }

    public function scopeForClass(Builder $query, ?int $classId): Builder
    {
        return $classId === null ? $query->whereRaw('1 = 0') : $query->where('class_id', $classId);
    }
}
