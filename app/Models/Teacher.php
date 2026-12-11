<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Teacher extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'employee_number',
        'specialization',
        'room',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function homeroomClasses(): HasMany
    {
        return $this->hasMany(SchoolClass::class, 'homeroom_teacher_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /*
    |--------------------------------------------------------------------------
    | Teaching assignments
    |--------------------------------------------------------------------------
    | A row in "schedules" (teacher_id + class_id + subject_id) IS the teaching
    | assignment: it says "this teacher teaches this subject to this class".
    | Everything below is derived from that table, so no extra table is needed.
    */

    /** Classes this teacher teaches (distinct, through schedules). */
    public function taughtClasses(): BelongsToMany
    {
        return $this->belongsToMany(SchoolClass::class, 'schedules', 'teacher_id', 'class_id')->distinct();
    }

    /** Subjects this teacher teaches (distinct, through schedules). */
    public function taughtSubjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'schedules', 'teacher_id', 'subject_id')->distinct();
    }

    /** Does this teacher teach the given subject in the given class? */
    public function teaches(?int $classId, ?int $subjectId = null): bool
    {
        if ($classId === null) {
            return false;
        }

        return $this->schedules()
            ->where('class_id', $classId)
            ->when($subjectId, fn ($query, $id) => $query->where('subject_id', $id))
            ->exists();
    }

    /** Teachers that teach the given class (used for the student's "my teachers" list). */
    public function scopeTeachingClass(Builder $query, ?int $classId): Builder
    {
        return $query->whereIn('id', Schedule::query()->where('class_id', $classId)->select('teacher_id'));
    }
}
