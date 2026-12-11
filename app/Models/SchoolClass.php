<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

/**
 * "Class" is a reserved word in PHP, so the model is named SchoolClass
 * while the table keeps the conventional name "classes".
 */
class SchoolClass extends Model
{
    protected $table = 'classes';

    /** @var list<string> */
    protected $fillable = [
        'name',
        'level',
        'academic_year',
        'homeroom_teacher_id',
    ];

    public function homeroomTeacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class, 'homeroom_teacher_id');
    }

    public function students(): HasMany
    {
        return $this->hasMany(Student::class, 'class_id');
    }

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class, 'class_id');
    }

    /** Classes in which the given teacher has at least one lesson. */
    public function scopeTaughtBy(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('id', Schedule::query()->where('teacher_id', $teacher->id)->select('class_id'));
    }

    /** Teachers that teach this class (distinct, through schedules). */
    public function teachers(): BelongsToMany
    {
        return $this->belongsToMany(Teacher::class, 'schedules', 'class_id', 'teacher_id')->distinct();
    }

    /** Subjects taught in this class (distinct, through schedules). */
    public function subjects(): BelongsToMany
    {
        return $this->belongsToMany(Subject::class, 'schedules', 'class_id', 'subject_id')->distinct();
    }
}
