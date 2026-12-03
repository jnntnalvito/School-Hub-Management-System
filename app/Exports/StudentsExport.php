<?php

namespace App\Exports;

use App\Models\Student;
use Maatwebsite\Excel\Concerns\FromQuery;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class StudentsExport implements FromQuery, ShouldAutoSize, WithHeadings, WithMapping
{
    public function query()
    {
        return Student::query()->with(['user', 'schoolClass'])->orderBy('student_number');
    }

    /** @return list<string> */
    public function headings(): array
    {
        return ['Student Number', 'Name', 'Email', 'Class', 'Gender', 'Birth Date'];
    }

    /**
     * @param  Student  $student
     * @return list<string|null>
     */
    public function map($student): array
    {
        return [
            $student->student_number,
            $student->user->name,
            $student->user->email,
            $student->schoolClass?->name,
            $student->user->gender?->value,
            $student->birth_date?->toDateString(),
        ];
    }
}
