@php
    $viewer = auth()->user();
    $isStudent = $viewer->hasRole('student');

    // [label, route, active pattern(s), icon, permission, roles that must NOT see the item]
    $groups = [
        'Workspace' => [
            ['Overview', 'dashboard', 'dashboard', 'grid', null, []],
            ['Students', 'students.index', 'students.*', 'users', 'students.view', []],
            ['Teachers', 'teachers.index', 'teachers.*', 'award', 'teachers.view', ['teacher']],
            ['Classes', 'classes.index', 'classes.*', 'home', 'classes.view', []],
            ['Subjects', 'subjects.index', 'subjects.*', 'book-open', 'subjects.view', []],
        ],
        'Academics' => [
            ['Schedules', 'schedules.index', 'schedules.*', 'clock', 'schedules.view', []],
            ['Attendance', 'attendances.index', 'attendances.*', 'check-square', 'attendances.view', []],
            [$isStudent ? 'My Grades' : 'Grades', 'grades.index', 'grades.*', 'file-text', 'grades.view', []],
            [$isStudent ? 'My Report Card' : 'Reports', 'reports.index', 'reports.*', 'bar-chart', 'grades.report', ['teacher']],
        ],
        'Community' => [
            ['Information Hub', 'information.index', ['information.*', 'announcements.*', 'events.*'], 'message-square', 'announcements.view', []],
        ],
    ];
@endphp

<div id="sidebar-backdrop" data-sidebar-close class="fixed inset-0 z-30 hidden bg-slate-900/40 lg:hidden"></div>

<aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 -translate-x-full flex-col border-r border-slate-200 bg-white transition-transform lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">

    {{-- Brand --}}
    <div class="flex items-center justify-between px-6 py-6">
        <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-white">
                <x-icon name="grid" class="h-5 w-5" />
            </span>
            <span class="text-xl font-semibold text-slate-900">schoolhub</span>
        </a>
        <button type="button" data-sidebar-close class="rounded-lg p-1 text-slate-400 hover:bg-slate-100 lg:hidden">
            <x-icon name="x" class="h-5 w-5" />
        </button>
    </div>

    {{-- Navigation: an item shows up only if the user has its permission AND is not in its "hidden for" roles --}}
    <nav class="flex-1 space-y-6 overflow-y-auto px-4 pb-4">
        @foreach ($groups as $groupLabel => $items)
            @php
                $visible = collect($items)->filter(function ($item) use ($viewer) {
                    [$label, $route, $match, $icon, $permission, $hiddenFor] = $item;

                    if ($permission !== null && ! $viewer->can($permission)) {
                        return false;
                    }

                    return $hiddenFor === [] || ! $viewer->hasAnyRole($hiddenFor);
                });
            @endphp

            @if ($visible->isNotEmpty())
                <div>
                    <p class="px-3 pb-2 text-[11px] font-medium uppercase tracking-wider text-slate-400">{{ $groupLabel }}</p>
                    <ul class="space-y-1">
                        @foreach ($visible as [$label, $route, $match, $icon])
                            <li>
                                <a href="{{ route($route) }}"
                                   class="flex items-center gap-3 rounded-lg px-3 py-2.5 text-sm font-medium {{ request()->routeIs(...(array) $match) ? 'bg-indigo-50 text-indigo-600' : 'text-slate-600 hover:bg-slate-50 hover:text-slate-900' }}">
                                    <x-icon :name="$icon" class="h-5 w-5 shrink-0" />
                                    <span class="flex-1">{{ $label }}</span>
                                    @if ($route === 'information.index' && ($recentAnnouncements ?? 0) > 0)
                                        <span class="rounded-md bg-slate-100 px-1.5 py-0.5 text-xs text-slate-600">{{ $recentAnnouncements }}</span>
                                    @endif
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        @endforeach
    </nav>

    {{-- Help card --}}
    <div class="px-4 pb-4">
        <div class="rounded-xl bg-slate-50 p-4">
            <x-icon name="help-circle" class="h-6 w-6 text-indigo-500" />
            <p class="mt-3 text-sm font-semibold text-slate-900">A little help?</p>
            <p class="mt-1 text-xs text-slate-500">We're here for your school.</p>
            <a href="{{ Route::has('help') ? route('help') : '#' }}"
               @if (request()->routeIs('help')) aria-current="page" @endif
               class="mt-3 flex items-center justify-between rounded-lg border px-3 py-2 text-xs font-medium transition {{ request()->routeIs('help') ? 'border-indigo-300 bg-indigo-50 text-indigo-600' : 'border-slate-200 bg-white text-slate-700 hover:border-indigo-300 hover:bg-indigo-50 hover:text-indigo-600' }}">
                Help center
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </div>

    {{-- Workspace --}}
    <div class="flex items-center gap-3 border-t border-slate-200 px-4 py-4">
        <span class="flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-50 text-indigo-500">
            <x-icon name="home" class="h-5 w-5" />
        </span>
        <div class="min-w-0">
            <p class="truncate text-sm font-semibold text-slate-900">{{ config('app.name', 'School Hub') }}</p>
            <p class="text-xs text-slate-500">School workspace</p>
        </div>
    </div>
</aside>
