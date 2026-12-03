<?php

namespace App\Enums;

enum GradeType: string
{
    case Assignment = 'assignment';
    case Quiz = 'quiz';
    case Midterm = 'midterm';
    case Final = 'final';

    /** @return list<string> */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
