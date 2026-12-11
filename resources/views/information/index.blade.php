@extends('layouts.app')

@section('title', 'Information Hub')

@section('content')
    @php
        $tones = [
            'administration' => 'bg-indigo-50 text-indigo-600',
            'academics' => 'bg-emerald-50 text-emerald-600',
            'teachers' => 'bg-emerald-50 text-emerald-600',
            'student affairs' => 'bg-amber-50 text-amber-600',
            'community' => 'bg-amber-50 text-amber-600',
        ];
        $tabClass = fn (bool $active) => $active
            ? 'border-indigo-600 text-indigo-600'
            : 'border-transparent text-slate-500 hover:border-slate-300 hover:text-slate-700';
    @endphp

    <x-page-header title="Information Hub" subtitle="Announcements and events in one place.">
        @if ($tab === 'announcements')
            @can('announcements.create')
                <x-button :href="route('announcements.create')"><x-icon name="plus" class="h-4 w-4" /> New announcement</x-button>
            @endcan
        @else
            @can('events.create')
                <x-button :href="route('events.create')"><x-icon name="plus" class="h-4 w-4" /> Add event</x-button>
            @endcan
        @endif
    </x-page-header>

    {{-- Tabs --}}
    <div class="mb-6 border-b border-slate-200">
        <nav class="-mb-px flex gap-6" aria-label="Tabs">
            <a href="{{ route('information.index', ['tab' => 'announcements']) }}"
               @if ($tab === 'announcements') aria-current="page" @endif
               class="flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-medium {{ $tabClass($tab === 'announcements') }}">
                <x-icon name="message-square" class="h-4 w-4" />
                Announcements
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ $announcements->total() }}</span>
            </a>
            <a href="{{ route('information.index', ['tab' => 'events']) }}"
               @if ($tab === 'events') aria-current="page" @endif
               class="flex items-center gap-2 border-b-2 px-1 pb-3 text-sm font-medium {{ $tabClass($tab === 'events') }}">
                <x-icon name="calendar" class="h-4 w-4" />
                Events
                <span class="rounded-full bg-slate-100 px-2 py-0.5 text-xs text-slate-600">{{ $events->total() }}</span>
            </a>
        </nav>
    </div>

    @if ($tab === 'announcements')
        {{-- ============ Tab 1: Announcements ============ --}}
        <div class="space-y-4">
            @forelse ($announcements as $announcement)
                <article class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div class="min-w-0">
                            <h2 class="font-semibold text-slate-900">{{ $announcement->title }}</h2>
                            <p class="mt-1 flex flex-wrap items-center gap-2 text-xs text-slate-400">
                                <span class="rounded-md px-2 py-0.5 font-medium {{ $tones[strtolower($announcement->category)] ?? $tones['administration'] }}">{{ Str::headline($announcement->category) }}</span>
                                <span>{{ $announcement->published_at->format('M j, Y g:i A') }}</span>
                            </p>
                        </div>
                        <div class="whitespace-nowrap text-sm">
                            @can('announcements.update')
                                <a href="{{ route('announcements.edit', $announcement) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                            @endcan
                            @can('announcements.delete')
                                <form method="POST" action="{{ route('announcements.destroy', $announcement) }}" class="inline" onsubmit="return confirm('Delete this announcement?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                </form>
                            @endcan
                        </div>
                    </div>
                    <p class="mt-3 text-sm text-slate-600">{{ $announcement->body }}</p>
                </article>
            @empty
                <div class="rounded-2xl border border-slate-100 bg-white p-10 text-center text-sm text-slate-400 shadow-sm">No announcements yet.</div>
            @endforelse
        </div>

        @if ($announcements->hasPages())
            <div class="mt-4">{{ $announcements->links() }}</div>
        @endif
    @else
        {{-- ============ Tab 2: Events ============ --}}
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
                                <td class="px-4 py-3 font-medium text-slate-900">
                                    {{ $event->title }}
                                    @if ($event->starts_at->isFuture())
                                        <span class="ml-2 rounded-md bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-600">Upcoming</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3">
                                    {{ $event->starts_at->format('M j, Y g:i A') }}@if ($event->ends_at) – {{ $event->ends_at->format('g:i A') }}@endif
                                </td>
                                <td class="px-4 py-3">{{ $event->location ?? '-' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-md px-2 py-0.5 text-xs font-medium {{ $tones[strtolower($event->category)] ?? $tones['community'] }}">{{ Str::headline($event->category) }}</span>
                                </td>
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
    @endif
@endsection
