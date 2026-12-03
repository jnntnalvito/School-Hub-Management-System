@extends('layouts.app')

@section('title', 'Add grade')

@section('content')
    <x-page-header title="Add grade" subtitle="Scores must be between 0 and 100." />

    <form method="POST" action="{{ route('grades.store') }}" class="max-w-3xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf

        <div class="grid gap-5 md:grid-cols-2">
            <x-select name="student_id" label="Student" :options="$studentOptions" placeholder="Select student" required class="md:col-span-2" />
            <x-select name="subject_id" label="Subject" :options="$subjectOptions" placeholder="Select subject" required />
            <x-select name="type" label="Type" :options="$typeOptions" placeholder="Select type" required />
            <x-field name="score" label="Score" type="number" step="0.01" min="0" max="100" required />
            <x-select name="semester" label="Semester" :options="['1' => 'Semester 1', '2' => 'Semester 2']" placeholder="Select semester" required />
            <x-field name="academic_year" label="Academic year" :value="$academicYear" required />
            <x-field name="graded_at" label="Date" type="date" :value="now()->toDateString()" />
            @if ($needsTeacher)
                <x-select name="teacher_id" label="Teacher" :options="$teacherOptions" placeholder="Select teacher" required />
            @endif
            <x-field name="notes" label="Notes" class="md:col-span-2" />
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('grades.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
