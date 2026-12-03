@extends('layouts.app')

@section('title', $schoolClass ? 'Edit class' : 'Add class')

@section('content')
    <x-page-header :title="$schoolClass ? 'Edit class' : 'Add class'" />

    <form method="POST" action="{{ $schoolClass ? route('classes.update', $schoolClass) : route('classes.store') }}"
          class="max-w-2xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($schoolClass)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-field name="name" label="Class name" :value="$schoolClass?->name" placeholder="e.g. 10-A" required />
            <x-field name="level" label="Level (1-12)" type="number" min="1" max="12" :value="$schoolClass?->level" required />
            <x-field name="academic_year" label="Academic year" :value="$schoolClass?->academic_year" placeholder="2026/2027" required />
            <x-select name="homeroom_teacher_id" label="Homeroom teacher" :options="$teacherOptions" :value="$schoolClass?->homeroom_teacher_id" placeholder="None" />
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('classes.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
