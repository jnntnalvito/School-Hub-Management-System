@extends('layouts.app')

@section('title', 'Announcements')

@section('content')
    <x-page-header title="Announcements" subtitle="News for the school community.">
        @can('announcements.create')
            <x-button :href="route('announcements.create')"><x-icon name="plus" class="h-4 w-4" /> New announcement</x-button>
        @endcan
    </x-page-header>

    <div class="space-y-4">
        @forelse ($announcements as $announcement)
            <article class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="flex flex-wrap items-start justify-between gap-3">
                    <div class="min-w-0">
                        <h2 class="font-semibold text-slate-900">{{ $announcement->title }}</h2>
                        <p class="mt-1 text-xs text-slate-400">{{ Str::headline($announcement->category) }} · {{ $announcement->published_at->format('M j, Y g:i A') }}</p>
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
@endsection
