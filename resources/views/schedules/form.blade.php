@extends('layouts.app')

@section('title', 'Add lesson')

@section('content')
    <x-page-header title="Add lesson" subtitle="A class or teacher cannot have two overlapping lessons." />

    <form method="POST" action="{{ route('schedules.store') }}" class="max-w-3xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf

        <div class="grid gap-5 md:grid-cols-2">
            <x-select name="class_id" label="Class" :options="$classOptions" placeholder="Select class" required />
            <x-select name="subject_id" label="Subject" :options="$subjectOptions" placeholder="Select subject" required />
            <x-select name="teacher_id" label="Teacher" :options="$teacherOptions" placeholder="Select teacher" required />
            <x-select name="day_of_week" label="Day" :options="$dayOptions" placeholder="Select day" required />
            <x-field name="start_time" label="Start time" type="time" required />
            <x-field name="end_time" label="End time" type="time" required />
            <x-field name="room" label="Room" />
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('schedules.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
