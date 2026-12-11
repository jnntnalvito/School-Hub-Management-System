<?php

namespace App\Services;

use App\Enums\RoleName;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeacherService
{
    /**
     * @param  array<string, mixed>  $filters  Supported keys: search
     * @param  int|null  $classId  When given, only teachers that teach this class (used for students)
     */
    public function paginate(array $filters = [], int $perPage = 15, ?int $classId = null): LengthAwarePaginator
    {
        return Teacher::query()
            ->with('user')
            ->when($classId !== null, fn ($query) => $query->teachingClass($classId))
            ->when($filters['search'] ?? null, function ($query, $search) {
                // The OR conditions must live in their own group, otherwise they
                // would bypass the class restriction above.
                $query->where(function ($query) use ($search) {
                    $query->where('employee_number', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate($perPage)
            ->withQueryString();
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Teacher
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

            $user->assignRole(RoleName::Teacher->value);

            return $user->teacher()->create(Arr::only($data, ['employee_number', 'specialization', 'room']));
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Teacher $teacher, array $data): Teacher
    {
        return DB::transaction(function () use ($teacher, $data) {
            $userData = Arr::only($data, ['name', 'email', 'phone', 'address', 'gender']);

            if (! empty($data['password'])) {
                $userData['password'] = $data['password'];
            }

            $teacher->user->update($userData);
            $teacher->update(Arr::only($data, ['employee_number', 'specialization', 'room']));

            return $teacher->refresh();
        });
    }

    public function delete(Teacher $teacher): void
    {
        DB::transaction(fn () => $teacher->user->delete());
    }
}
