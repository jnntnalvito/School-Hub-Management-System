@extends('layouts.app')

@section('title', 'Overview')

@section('content')
    @php
        $tones = [
            'administration' => ['bg' => 'bg-indigo-50', 'text' => 'text-indigo-500', 'chip' => 'bg-indigo-50 text-indigo-600'],
            'academics' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-500', 'chip' => 'bg-emerald-50 text-emerald-600'],
            'teachers' => ['bg' => 'bg-emerald-50', 'text' => 'text-emerald-500', 'chip' => 'bg-emerald-50 text-emerald-600'],
            'student affairs' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-500', 'chip' => 'bg-amber-50 text-amber-600'],
            'community' => ['bg' => 'bg-amber-50', 'text' => 'text-amber-500', 'chip' => 'bg-amber-50 text-amber-600'],
        ];
        $fallback = $tones['administration'];
        $rate = $stats['attendance']['rate'];
        $rateDelta = $stats['attendance']['delta'];
    @endphp

    <div class="space-y-6">

        {{-- Greeting --}}
        <div class="flex flex-wrap items-start justify-between gap-4">
            <div>
                <h1 class="text-2xl font-semibold text-slate-900">{{ $greeting }}, {{ Str::before(auth()->user()->name, ' ') }}</h1>
                <p class="mt-1 text-sm text-slate-500">Here's what's happening at your school today.</p>
            </div>
            <div class="flex items-center gap-2 rounded-xl border border-slate-200 bg-white px-4 py-2.5 text-sm text-slate-700 shadow-sm">
                <x-icon name="calendar" class="h-4 w-4 text-slate-400" />
                {{ now()->format('l, F j, Y') }}
            </div>
        </div>

        {{-- Stat cards --}}
        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
            <x-stat-card label="Total Students" :value="number_format($stats['students']['total'])" icon="users" tone="indigo"
                         :delta="$stats['students']['delta']" hint="vs. last month" />

            <x-stat-card label="Total Teachers" :value="number_format($stats['teachers']['total'])" icon="award" tone="emerald"
                         :delta="$stats['teachers']['delta']" hint="vs. last month" />

            <x-stat-card label="Attendance Rate" :value="$rate !== null ? $rate.'%' : '-'" icon="check-circle" tone="indigo"
                         :delta="$rateDelta" delta-suffix="%" hint="vs. last week" />

            <x-stat-card label="Upcoming Events" :value="$stats['events']['upcoming']" icon="calendar" tone="amber"
                         :chip="$stats['events']['this_week'].' this week'" :hint="'in '.$stats['events']['month']" />
        </div>

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Attendance chart --}}
            <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm lg:col-span-2">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-900">Attendance Trends</h2>
                        <p class="text-xs text-slate-400">A little progress, every day.</p>
                    </div>
                    <span class="rounded-lg border border-slate-200 px-3 py-1.5 text-xs text-slate-600">Last 7 days</span>
                </div>

                <div class="mt-4 flex items-center gap-3">
                    <span class="text-3xl font-semibold text-slate-900">{{ $rate !== null ? $rate.'%' : '-' }}</span>
                    @if ($rateDelta !== null)
                        <span class="rounded-md px-2 py-1 text-xs font-medium {{ $rateDelta >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                            {{ $rateDelta >= 0 ? '↑ +' : '↓ ' }}{{ $rateDelta }}%
                        </span>
                        <span class="text-xs text-slate-400">vs. previous week</span>
                    @endif
                </div>

                @if ($chart['has_data'])
                    <svg viewBox="0 0 {{ $chart['width'] + 60 }} {{ $chart['height'] + 44 }}" class="mt-4 w-full" role="img" aria-label="Daily attendance rate for the last 7 days">
                        <defs>
                            <linearGradient id="attendance-fill" x1="0" y1="0" x2="0" y2="1">
                                <stop offset="0%" stop-color="#6366f1" stop-opacity="0.18" />
                                <stop offset="100%" stop-color="#6366f1" stop-opacity="0" />
                            </linearGradient>
                        </defs>
                        <g transform="translate(48, 10)">
                            @foreach ($chart['y_labels'] as $label)
                                <line x1="0" x2="{{ $chart['width'] }}" y1="{{ $label['y'] }}" y2="{{ $label['y'] }}" stroke="#eef0f6" />
                                <text x="-10" y="{{ $label['y'] + 4 }}" text-anchor="end" font-size="11" fill="#94a3b8">{{ $label['label'] }}</text>
                            @endforeach

                            <line x1="0" x2="{{ $chart['width'] }}" y1="{{ $chart['target_y'] }}" y2="{{ $chart['target_y'] }}" stroke="#cbd5e1" stroke-dasharray="4 4" />

                            <path d="{{ $chart['area'] }}" fill="url(#attendance-fill)" />
                            <path d="{{ $chart['line'] }}" fill="none" stroke="#6366f1" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" />
                            <circle cx="{{ $chart['last'][0] }}" cy="{{ $chart['last'][1] }}" r="4" fill="#6366f1" stroke="#ffffff" stroke-width="2" />

                            @foreach ($chart['x_labels'] as $label)
                                <text x="{{ $label['x'] }}" y="{{ $chart['height'] + 26 }}" text-anchor="middle" font-size="11" fill="#94a3b8">{{ $label['label'] }}</text>
                            @endforeach
                        </g>
                    </svg>
                @else
                    <div class="mt-6 flex h-40 items-center justify-center rounded-xl bg-slate-50 text-sm text-slate-400">
                        No attendance data yet. Record attendance to see the trend.
                    </div>
                @endif

                <div class="mt-3 flex justify-between border-t border-slate-100 pt-3 text-[11px] text-slate-400">
                    <span>Daily attendance · All classes</span>
                    <span>Target 95%</span>
                </div>
            </section>

            {{-- Announcements --}}
            <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <div class="flex items-start justify-between">
                    <div>
                        <h2 class="font-semibold text-slate-900">Recent Announcements</h2>
                        <p class="text-xs text-slate-400">The latest from your school community</p>
                    </div>
                    @can('announcements.view')
                        <a href="{{ route('information.index', ['tab' => 'announcements']) }}" class="text-xs font-medium text-indigo-600 hover:underline">View all</a>
                    @endcan
                </div>

                <ul class="mt-5 space-y-5">
                    @forelse ($announcements as $announcement)
                        @php $tone = $tones[strtolower($announcement->category)] ?? $fallback; @endphp
                        <li class="flex gap-3">
                            <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $tone['bg'] }} {{ $tone['text'] }}">
                                <x-icon name="volume" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <p class="truncate text-sm font-semibold text-slate-900">{{ $announcement->title }}</p>
                                <p class="truncate text-xs text-slate-500">{{ $announcement->body }}</p>
                                <p class="mt-1 text-[11px] text-slate-400">{{ Str::headline($announcement->category) }} · {{ $announcement->published_at->diffForHumans() }}</p>
                            </div>
                        </li>
                    @empty
                        <li class="rounded-xl bg-slate-50 p-4 text-sm text-slate-400">No announcements yet.</li>
                    @endforelse
                </ul>
            </section>
        </div>

        {{-- Upcoming events --}}
        <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
            <div class="flex items-start justify-between">
                <div>
                    <h2 class="font-semibold text-slate-900">Coming up this week</h2>
                    <p class="text-xs text-slate-400">A quick look at what's ahead.</p>
                </div>
                @can('events.view')
                    <a href="{{ route('information.index', ['tab' => 'events']) }}" class="flex items-center gap-1 text-xs font-medium text-indigo-600 hover:underline">
                        View calendar <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                    </a>
                @endcan
            </div>

            <div class="mt-5 grid gap-4 md:grid-cols-3">
                @forelse ($events as $event)
                    @php $tone = $tones[strtolower($event->category)] ?? $fallback; @endphp
                    <div class="flex gap-3 rounded-xl border border-slate-100 p-4">
                        <div class="flex h-14 w-12 shrink-0 flex-col items-center justify-center rounded-lg bg-slate-50">
                            <span class="text-[10px] font-medium uppercase text-slate-400">{{ $event->starts_at->format('D') }}</span>
                            <span class="text-lg font-semibold text-slate-900">{{ $event->starts_at->format('j') }}</span>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="truncate text-sm font-semibold text-slate-900">{{ $event->title }}</p>
                            <p class="mt-1 flex items-center gap-1 text-xs text-slate-500">
                                <x-icon name="clock" class="h-3.5 w-3.5" />
                                {{ $event->starts_at->format('g:i A') }}@if ($event->ends_at) – {{ $event->ends_at->format('g:i A') }}@endif
                            </p>
                            <div class="mt-2 flex items-end justify-between gap-2">
                                <span class="truncate text-xs text-slate-400">{{ $event->location }}</span>
                                <span class="rounded-md px-2 py-0.5 text-[11px] font-medium {{ $tone['chip'] }}">{{ Str::headline($event->category) }}</span>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="rounded-xl bg-slate-50 p-4 text-sm text-slate-400 md:col-span-3">No events scheduled for the next 7 days.</div>
                @endforelse
            </div>
        </section>
    </div>
@endsection
