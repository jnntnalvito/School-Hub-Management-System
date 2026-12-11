<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class StudentService
{
    /**
     * @param  array<string, mixed>  $filters  Supported keys: search, class_id
     * @param  Teacher|null  $taughtBy  When given, only students in classes this teacher teaches
     */
    public function paginate(array $filters = [], int $perPage = 15, ?Teacher $taughtBy = null): LengthAwarePaginator
    {
        return Student::query()
            ->with(['user', 'schoolClass'])
            ->when($taughtBy, fn ($query, Teacher $teacher) => $query->taughtBy($teacher))
            ->when($filters['class_id'] ?? null, fn ($query, $classId) => $query->where('class_id', $classId))
            ->when($filters['search'] ?? null, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('student_number', 'like', "%{$search}%")
                        ->orWhereHas('user', function ($user) use ($search) {
                            $user->where('name', 'like', "%{$search}%")
                                ->orWhere('email', 'like', "%{$search}%");
                        });
                });
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * Creates the login account, assigns the "student" role and stores the student profile.
     * If no password is given a random one is generated (the student must use "Forgot password").
     *
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Student
    {
        return DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'] ?? Str::password(12),
                'phone' => $data['phone'] ?? null,
                'address' => $data['address'] ?? null,
                'gender' => $data['gender'] ?? null,
            ]);

            $user->assignRole(RoleName::Student->value);

            return $user->student()->create([
                'class_id' => $data['class_id'] ?? null,
                'student_number' => $data['student_number'],
                'birth_date' => $data['birth_date'] ?? null,
            ]);
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Student $student, array $data): Student
    {
        return DB::transaction(function () use ($student, $data) {
            $userData = Arr::only($data, ['name', 'email', 'phone', 'address', 'gender']);

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $student->user->update($userData);
            $student->update(Arr::only($data, ['class_id', 'student_number', 'birth_date']));

            return $student->refresh();
        });
    }

    /** Deleting the user also removes the student row (ON DELETE CASCADE). */
    public function delete(Student $student): void
    {
        DB::transaction(fn () => $student->user->delete());
    }
}
