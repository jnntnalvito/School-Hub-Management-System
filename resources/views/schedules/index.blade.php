@extends('layouts.app')

@section('title', 'Schedules')

@section('content')
    <x-page-header title="Schedules"
                   :subtitle="match ($viewerType) { 'student' => 'Your class timetable.', 'teacher' => 'Your teaching timetable.', default => 'Weekly timetable per class.' }">
        @can('schedules.create')
            <x-button :href="route('schedules.create')"><x-icon name="plus" class="h-4 w-4" /> Add lesson</x-button>
        @endcan
    </x-page-header>

    @if ($canFilterByClass)
        <form method="GET" action="{{ route('schedules.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
            <x-select name="class_id" label="Class" :options="$classOptions" :value="request('class_id')" placeholder="All classes" />
            <x-button type="submit" variant="secondary">Filter</x-button>
        </form>
    @endif

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Day</th>
                        <th class="px-4 py-3">Time</th>
                        <th class="px-4 py-3">Subject</th>
                        <th class="px-4 py-3">Teacher</th>
                        <th class="px-4 py-3">Room</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($schedules as $schedule)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $schedule->schoolClass->name }}</td>
                            <td class="px-4 py-3">{{ $schedule->day_of_week->name }}</td>
                            <td class="px-4 py-3">{{ substr($schedule->start_time, 0, 5) }} - {{ substr($schedule->end_time, 0, 5) }}</td>
                            <td class="px-4 py-3">{{ $schedule->subject->name }}</td>
                            <td class="px-4 py-3">{{ $schedule->teacher->user->name }}</td>
                            <td class="px-4 py-3">{{ $schedule->room ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('schedules.delete')
                                    <form method="POST" action="{{ route('schedules.destroy', $schedule) }}" class="inline" onsubmit="return confirm('Delete this lesson?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-4 py-10 text-center text-slate-400">No lessons scheduled.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($schedules->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $schedules->links() }}</div>
        @endif
    </div>
@endsection
