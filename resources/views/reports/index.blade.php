@extends('layouts.app')

@section('title', $ownStudent ? 'My Report Card' : 'Reports')

@section('content')
    <x-page-header :title="$ownStudent ? 'My Report Card' : 'Reports'"
                   :subtitle="$ownStudent ? 'Download your own report card as a PDF.' : 'Generate a PDF report card for a student.'" />

    <form method="GET" action="{{ route('reports.report-card') }}" class="max-w-2xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        <div class="grid gap-5 md:grid-cols-2">
            @if ($ownStudent)
                {{-- A student can only print their own report card (also enforced on the server). --}}
                <div class="md:col-span-2 rounded-xl bg-slate-50 px-4 py-3 text-sm">
                    <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Student</p>
                    <p class="mt-1 font-semibold text-slate-900">{{ $ownStudent->user->name }}</p>
                    <p class="text-slate-500">{{ $ownStudent->student_number }} · {{ $ownStudent->schoolClass?->name ?? 'No class' }}</p>
                </div>
            @else
                <x-select name="student_id" label="Student" :options="$studentOptions" placeholder="Select student" required class="md:col-span-2" />
            @endif

            <x-field name="academic_year" label="Academic year" :value="$academicYear" required />
            <x-select name="semester" label="Semester" :options="['1' => 'Semester 1', '2' => 'Semester 2']" value="1" required />
        </div>

        <div class="mt-6">
            <x-button type="submit"><x-icon name="download" class="h-4 w-4" /> Download report card (PDF)</x-button>
        </div>
    </form>
@endsection
