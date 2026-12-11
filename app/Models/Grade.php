<?php

namespace App\Models;

use App\Enums\GradeType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;
use App\Support\AccessScope;

class Grade extends Model
{
    /** @var list<string> */
    protected $fillable = [
        'student_id',
        'subject_id',
        'teacher_id',
        'type',
        'score',
        'semester',
        'academic_year',
        'graded_at',
        'notes',
    ];

    /** @return array<string, string> */
    protected function casts(): array
    {
        return [
            'type' => GradeType::class,
            'score' => 'decimal:2',
            'graded_at' => 'date',
        ];
    }

    public function student(): BelongsTo
    {
        return $this->belongsTo(Student::class);
    }

    public function subject(): BelongsTo
    {
        return $this->belongsTo(Subject::class);
    }

    public function teacher(): BelongsTo
    {
        return $this->belongsTo(Teacher::class);
    }

    /**
     * Restricts the query to the grades the given user may see:
     *  - admin   : everything
     *  - teacher : grades of the subjects they teach, for students in the classes they teach it to
     *  - student : only their own grades
     *  - others  : nothing
     */
    public function scopeVisibleTo(Builder $query, User $user): Builder
    {
        $scope = AccessScope::for($user);

        if ($scope->isAll()) {
            return $query;
        }

        if ($scope->isTeacher()) {
            return $query->whereExists(function ($sub) use ($scope) {
                $sub->selectRaw('1')
                    ->from('schedules')
                    ->join('students', 'students.class_id', '=', 'schedules.class_id')
                    ->whereColumn('students.id', 'grades.student_id')
                    ->whereColumn('schedules.subject_id', 'grades.subject_id')
                    ->where('schedules.teacher_id', $scope->teacher->id);
            });
        }

        if ($scope->isStudent()) {
            return $query->where('student_id', $scope->student->id);
        }

        return $query->whereRaw('1 = 0');
    }
}
