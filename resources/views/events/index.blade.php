@extends('layouts.app')

@section('title', 'Events')

@section('content')
    <x-page-header title="Events" subtitle="School calendar.">
        @can('events.create')
            <x-button :href="route('events.create')"><x-icon name="plus" class="h-4 w-4" /> Add event</x-button>
        @endcan
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Event</th>
                        <th class="px-4 py-3">When</th>
                        <th class="px-4 py-3">Location</th>
                        <th class="px-4 py-3">Category</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($events as $event)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $event->title }}</td>
                            <td class="px-4 py-3">
                                {{ $event->starts_at->format('M j, Y g:i A') }}@if ($event->ends_at) – {{ $event->ends_at->format('g:i A') }}@endif
                            </td>
                            <td class="px-4 py-3">{{ $event->location ?? '-' }}</td>
                            <td class="px-4 py-3">{{ Str::headline($event->category) }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('events.update')
                                    <a href="{{ route('events.edit', $event) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                                @endcan
                                @can('events.delete')
                                    <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline" onsubmit="return confirm('Delete this event?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">No events yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($events->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $events->links() }}</div>
        @endif
    </div>
@endsection
