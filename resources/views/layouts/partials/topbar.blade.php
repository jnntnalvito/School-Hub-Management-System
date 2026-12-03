@php
    $user = auth()->user();
    $initials = \Illuminate\Support\Str::upper(
        collect(explode(' ', trim($user->name)))->take(2)->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->implode('')
    );
    $roleLabel = \Illuminate\Support\Str::headline($user->getRoleNames()->first() ?? 'user');
@endphp

<header class="sticky top-0 z-20 flex h-[72px] items-center gap-4 border-b border-slate-200 bg-white/90 px-4 backdrop-blur sm:px-8">
    <button type="button" data-sidebar-open class="rounded-lg p-2 text-slate-500 hover:bg-slate-100 lg:hidden" aria-label="Open menu">
        <x-icon name="menu" class="h-6 w-6" />
    </button>

    {{-- Search (visual only for now) --}}
    <div class="relative hidden w-full max-w-sm sm:block">
        <x-icon name="search" class="pointer-events-none absolute left-3 top-1/2 h-4 w-4 -translate-y-1/2 text-slate-400" />
        <input type="search" placeholder="Search anything..."
               class="w-full rounded-lg border-0 bg-slate-50 py-2 pl-9 pr-3 text-sm text-slate-700 placeholder:text-slate-400 focus:outline-none focus:ring-2 focus:ring-indigo-200">
    </div>

    <div class="ml-auto flex items-center gap-4">
        <div class="hidden items-center gap-2 text-sm text-slate-600 md:flex">
            <span class="h-2 w-2 rounded-full bg-emerald-500"></span>
            {{ $academicYear ?? '' }}
        </div>

        <button type="button" class="relative rounded-lg p-2 text-slate-500 hover:bg-slate-100" aria-label="Notifications">
            <x-icon name="bell" class="h-5 w-5" />
            <span class="absolute right-2 top-2 h-1.5 w-1.5 rounded-full bg-indigo-500"></span>
        </button>

        {{-- User menu --}}
        <div class="relative">
            <button type="button" id="user-menu-button" class="flex items-center gap-3 rounded-lg px-1 py-1 text-left hover:bg-slate-50">
                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-indigo-100 text-sm font-semibold text-indigo-600">{{ $initials }}</span>
                <span class="hidden leading-tight sm:block">
                    <span class="block text-sm font-semibold text-slate-900">{{ $user->name }}</span>
                    <span class="block text-xs text-slate-500">{{ $roleLabel }}</span>
                </span>
                <x-icon name="chevron-down" class="hidden h-4 w-4 text-slate-400 sm:block" />
            </button>

            <div id="user-menu" class="absolute right-0 mt-2 hidden w-48 rounded-xl border border-slate-200 bg-white py-1 shadow-lg">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="flex w-full items-center gap-2 px-4 py-2 text-left text-sm text-slate-700 hover:bg-slate-50">
                        <x-icon name="log-out" class="h-4 w-4" />
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </div>
</header>
