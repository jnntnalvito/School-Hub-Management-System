<?php

namespace App\Models;

use App\Enums\GradeType;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}
