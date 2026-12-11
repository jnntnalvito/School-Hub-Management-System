@extends('layouts.app')

@section('title', 'Grades')

@section('content')
    <x-page-header :title="$isStudent ? 'My Grades' : 'Grades'"
                   :subtitle="$isStudent ? 'Your assignments, quizzes, midterm and final scores.' : 'Assignments, quizzes, midterm and final scores.'">
        @can('grades.create')
            <x-button :href="route('grades.create')"><x-icon name="plus" class="h-4 w-4" /> Add grade</x-button>
        @endcan
    </x-page-header>

    <form method="GET" action="{{ route('grades.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
        @unless ($isStudent)
            <x-field name="search" label="Student" :value="request('search')" placeholder="Name or number" />
        @endunless
        <x-select name="subject_id" label="Subject" :options="$subjectOptions" :value="request('subject_id')" placeholder="All subjects" />
        <x-select name="semester" label="Semester" :options="['1' => 'Semester 1', '2' => 'Semester 2']" :value="request('semester')" placeholder="All" />
        <x-field name="academic_year" label="Academic year" :value="request('academic_year')" placeholder="2026/2027" />
        <x-button type="submit" variant="secondary">Filter</x-button>
    </form>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        @unless ($isStudent)
                            <th class="px-4 py-3">Student</th>
                        @endunless
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Type</th>
                        <th class="px-4 py-3">Score</th>
                        <th class="px-4 py-3">Period</th>
                        <th class="px-4 py-3">Teacher</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($grades as $grade)
                        <tr class="hover:bg-slate-50/60">
                            @unless ($isStudent)
                                <td class="px-4 py-3">
                                    <p class="font-medium text-slate-900">{{ $grade->student->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $grade->student->student_number }}</p>
                                </td>
                            @endunless
                            <td class="px-4 py-3">{{ $grade->subject->name }}</td>
                            <td class="px-4 py-3">{{ $grade->type->name }}</td>
                            <td class="px-4 py-3 font-semibold text-slate-900">{{ number_format((float) $grade->score, 2) }}</td>
                            <td class="px-4 py-3">{{ $grade->academic_year }} · S{{ $grade->semester }}</td>
                            <td class="px-4 py-3">{{ $grade->teacher->user->name }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('grades.delete')
                                    <form method="POST" action="{{ route('grades.destroy', $grade) }}" class="inline" onsubmit="return confirm('Delete this grade?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No grades found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($grades->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $grades->links() }}</div>
        @endif
    </div>
@endsection
