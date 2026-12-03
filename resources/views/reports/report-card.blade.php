<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>Report Card - {{ $student->user->name }}</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 12px; color: #111; }
        h1 { font-size: 18px; margin: 0 0 4px; }
        .muted { color: #555; }
        table { width: 100%; border-collapse: collapse; margin-top: 16px; }
        th, td { border: 1px solid #999; padding: 6px 8px; text-align: left; }
        th { background: #eee; }
        .right { text-align: right; }
        .total td { font-weight: bold; background: #f6f6f6; }
    </style>
</head>
<body>
    <h1>School Hub &ndash; Report Card</h1>
    <p class="muted">Academic year {{ $academicYear }}, semester {{ $semester }}</p>

    <table>
        <tr><th style="width:25%">Name</th><td>{{ $student->user->name }}</td></tr>
        <tr><th>Student number</th><td>{{ $student->student_number }}</td></tr>
        <tr><th>Class</th><td>{{ $student->schoolClass?->name ?? '-' }}</td></tr>
    </table>

    <table>
        <thead>
            <tr>
                <th>Code</th>
                <th>Subject</th>
                <th class="right">Assessments</th>
                <th class="right">Average</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($rows as $row)
                <tr>
                    <td>{{ $row['code'] }}</td>
                    <td>{{ $row['subject'] }}</td>
                    <td class="right">{{ $row['count'] }}</td>
                    <td class="right">{{ number_format($row['average'], 2) }}</td>
                </tr>
            @empty
                <tr><td colspan="4" class="muted">No grades recorded for this period.</td></tr>
            @endforelse
            @if ($overall !== null)
                <tr class="total">
                    <td colspan="3" class="right">Overall average</td>
                    <td class="right">{{ number_format($overall, 2) }}</td>
                </tr>
            @endif
        </tbody>
    </table>
</body>
</html>
