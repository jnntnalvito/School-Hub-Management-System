<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Builder;

class Student extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'user_id',
        'class_id',
        'student_number',
        'birth_date',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'birth_date' => 'date',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function schoolClass(): BelongsTo
    {
        return $this->belongsTo(SchoolClass::class, 'class_id');
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(Attendance::class);
    }

    public function grades(): HasMany
    {
        return $this->hasMany(Grade::class);
    }

    /** Students that sit in a class the given teacher teaches. */
    public function scopeTaughtBy(Builder $query, Teacher $teacher): Builder
    {
        return $query->whereIn('class_id', Schedule::query()->where('teacher_id', $teacher->id)->select('class_id'));
    }
}
