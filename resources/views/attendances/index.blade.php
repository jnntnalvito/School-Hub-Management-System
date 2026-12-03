@extends('layouts.app')

@section('title', 'Attendance')

@section('content')
    <x-page-header title="Attendance" subtitle="Pick a lesson and a date, then record who is present." />

    <form method="GET" action="{{ route('attendances.index') }}" class="mb-6 flex flex-wrap items-end gap-3 rounded-2xl border border-slate-100 bg-white p-4 shadow-sm">
        <div class="min-w-64">
            <label for="schedule_id" class="mb-1 block text-sm font-medium text-slate-700">Lesson</label>
            <select id="schedule_id" name="schedule_id" required class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <option value="">Select lesson</option>
                @foreach ($schedules as $schedule)
                    <option value="{{ $schedule->id }}" @selected(optional($selected)->id === $schedule->id)>{{ $schedule->label }}</option>
                @endforeach
            </select>
        </div>
        <x-field name="date" label="Date" type="date" :value="$date" required />
        <x-button type="submit" variant="secondary">Load students</x-button>
    </form>

    @if ($selected)
        <form method="POST" action="{{ route('attendances.store') }}" class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            @csrf
            <input type="hidden" name="schedule_id" value="{{ $selected->id }}">
            <input type="hidden" name="date" value="{{ $date }}">

            <div class="border-b border-slate-100 px-4 py-3">
                <p class="font-semibold text-slate-900">{{ $selected->label }}</p>
                <p class="text-xs text-slate-400">{{ \Illuminate\Support\Carbon::parse($date)->format('l, F j, Y') }}</p>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-100 text-sm">
                    <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                        <tr>
                            <th class="px-4 py-3">Student</th>
                            @foreach ($statuses as $status)
                                <th class="px-3 py-3 text-center">{{ $status->name }}</th>
                            @endforeach
                            <th class="px-4 py-3">Notes</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @forelse ($students as $index => $student)
                            @php
                                $current = $existing->get($student->id)?->status?->value ?? 'present';
                            @endphp
                            <tr>
                                <td class="px-4 py-3">
                                    <input type="hidden" name="records[{{ $index }}][student_id]" value="{{ $student->id }}">
                                    <p class="font-medium text-slate-900">{{ $student->user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $student->student_number }}</p>
                                </td>
                                @foreach ($statuses as $status)
                                    <td class="px-3 py-3 text-center">
                                        <input type="radio" name="records[{{ $index }}][status]" value="{{ $status->value }}"
                                               class="h-4 w-4 border-slate-300 text-indigo-600" @checked($current === $status->value)>
                                    </td>
                                @endforeach
                                <td class="px-4 py-3">
                                    <input type="text" name="records[{{ $index }}][notes]" value="{{ $existing->get($student->id)?->notes }}" maxlength="255"
                                           class="block w-full rounded-lg border border-slate-300 px-3 py-1.5 text-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="{{ count($statuses) + 2 }}" class="px-4 py-10 text-center text-slate-400">This class has no students yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($students->isNotEmpty())
                @can('attendances.record')
                    <div class="border-t border-slate-100 px-4 py-4">
                        <x-button type="submit">Save attendance</x-button>
                    </div>
                @endcan
            @endif
        </form>
    @endif
@endsection
