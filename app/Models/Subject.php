<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Subject extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'code',
        'name',
        'description',
    ];

    public function schedules(): HasMany
    {
        return $this->hasMany(Schedule::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /** Subjects the given teacher teaches (in any class). */
    public function scopeTaughtBy(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('id', Schedule::query()->where('teacher_id', $teacher->id)->select('subject_id'));
    }
}
