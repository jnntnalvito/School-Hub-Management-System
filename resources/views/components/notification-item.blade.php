@props(['notification'])

@php
    $types = [
        'announcement' => ['icon' => 'volume', 'tone' => 'bg-indigo-50 text-indigo-600'],
        'grade' => ['icon' => 'file-text', 'tone' => 'bg-emerald-50 text-emerald-600'],
        'schedule' => ['icon' => 'clock', 'tone' => 'bg-amber-50 text-amber-600'],
        'attendance' => ['icon' => 'check-square', 'tone' => 'bg-sky-50 text-sky-600'],
        'event' => ['icon' => 'calendar', 'tone' => 'bg-violet-50 text-violet-600'],
    ];
    $type = $types[$notification['type']] ?? $types['announcement'];
    $unread = ! $notification['read'];
@endphp

<div @if ($unread) data-notification-unread @endif
     class="flex gap-3 px-4 py-3 transition hover:bg-slate-50 {{ $unread ? 'bg-indigo-50/60' : '' }}">
    <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $type['tone'] }}">
        <x-icon :name="$type['icon']" class="h-5 w-5" />
    </span>

    <div class="min-w-0 flex-1">
        <p class="text-sm {{ $unread ? 'font-semibold text-slate-900' : 'font-medium text-slate-700' }}">{{ $notification['title'] }}</p>
        <p class="mt-0.5 text-xs leading-relaxed text-slate-500">{{ $notification['body'] }}</p>
        <p class="mt-1 text-[11px] text-slate-400">{{ $notification['time']->diffForHumans() }}</p>
    </div>

    @if ($unread)
        <span data-unread-dot class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-indigo-500" aria-label="Unread"></span>
    @endif
</div>
