<?php

namespace App\Imports;

use App\Models\SchoolClass;
use App\Services\StudentService;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;

/**
 * Expected header row: name, email, student_number, class, gender, birth_date
 * ("class" is the class name, e.g. 10-A; birth_date format: YYYY-MM-DD).
 */
class StudentsImport implements ToCollection, WithHeadingRow, WithValidation
{
    public function __construct(private readonly StudentService $students)
    {
    }

    public function collection(Collection $rows): void
    {
        $classes = SchoolClass::query()->pluck('id', 'name');

        DB::transaction(function () use ($rows, $classes) {
            foreach ($rows as $row) {
                $this->students->create([
                    'name' => $row['name'],
                    'email' => $row['email'],
                    'student_number' => (string) $row['student_number'],
                    'class_id' => $classes->get($row['class'] ?? ''),
                    'gender' => $row['gender'] ?? null,
                    'birth_date' => $row['birth_date'] ?? null,
                ]);
            }
        });
    }

    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            '*.name' => ['required', 'string', 'max:255'],
            '*.email' => ['required', 'email', 'distinct', 'unique:users,email'],
            '*.student_number' => ['required', 'distinct', 'unique:students,student_number'],
            '*.gender' => ['nullable', 'in:male,female'],
        ];
    }
}
