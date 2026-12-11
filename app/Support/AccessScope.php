<?php

namespace App\Support;

use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;

/**
 * Describes how much school data a signed-in user may see.
 *
 *   all     -> admin: everything
 *   teacher -> only the classes / subjects / students they teach (derived from "schedules")
 *   student -> only their own class and their own records
 *   none    -> a user without a usable role/profile: nothing
 */
final class AccessScope
{
    private function __construct(
        public readonly string $type,
        public readonly ?Teacher $teacher = null,
        public readonly ?Student $student = null,
    ) {
    }

    public static function for(User $user): self
    {
        if ($user->hasRole('admin')) {
            return new self('all');
        }

        if ($user->hasRole('teacher') && $user->teacher) {
            return new self('teacher', teacher: $user->teacher);
        }

        if ($user->hasRole('student') && $user->student) {
            return new self('student', student: $user->student);
        }

        return new self('none');
    }

    public function isAll(): bool
    {
        return $this->type === 'all';
    }

    public function isTeacher(): bool
    {
        return $this->type === 'teacher';
    }

    public function isStudent(): bool
    {
        return $this->type === 'student';
    }

    public function isNone(): bool
    {
        return $this->type === 'none';
    }
}
