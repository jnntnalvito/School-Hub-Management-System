@props(['label', 'value', 'icon', 'tone' => 'indigo', 'delta' => null, 'deltaSuffix' => '', 'hint' => null, 'chip' => null])

@php
    $tones = [
        'indigo' => 'bg-indigo-50 text-indigo-500',
        'emerald' => 'bg-emerald-50 text-emerald-500',
        'amber' => 'bg-amber-50 text-amber-500',
    ];
@endphp

<div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
    <div class="flex items-start justify-between">
        <p class="text-sm text-slate-500">{{ $label }}</p>
        <span class="flex h-10 w-10 items-center justify-center rounded-xl {{ $tones[$tone] ?? $tones['indigo'] }}">
            <x-icon :name="$icon" class="h-5 w-5" />
        </span>
    </div>

    <p class="mt-2 text-3xl font-semibold text-slate-900">{{ $value }}</p>

    <div class="mt-4 flex items-center gap-2 text-xs text-slate-400">
        @if ($chip)
            <span class="rounded-md bg-indigo-50 px-2 py-1 font-medium text-indigo-600">{{ $chip }}</span>
        @elseif ($delta !== null)
            <span class="rounded-md px-2 py-1 font-medium {{ $delta >= 0 ? 'bg-emerald-50 text-emerald-600' : 'bg-rose-50 text-rose-600' }}">
                {{ $delta >= 0 ? '↑ +' : '↓ ' }}{{ $delta }}{{ $deltaSuffix }}
            </span>
        @endif
        @if ($hint)
            <span>{{ $hint }}</span>
        @endif
    </div>
</div>
