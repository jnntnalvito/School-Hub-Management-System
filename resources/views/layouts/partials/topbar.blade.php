@php
    $user = auth()->user();
    $initials = \Illuminate\Support\Str::upper(
        collect(explode(' ', trim($user->name)))->take(2)->map(fn ($part) => \Illuminate\Support\Str::substr($part, 0, 1))->implode('')
    );
    $roleLabel = \Illuminate\Support\Str::headline($user->getRoleNames()->first() ?? 'user');
    $unread = $unreadNotifications ?? 0;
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

        {{-- Notifications --}}
        <div class="relative">
            <button type="button" id="notification-button" aria-haspopup="true" aria-expanded="false" aria-label="Notifications"
                    class="relative rounded-lg p-2 text-slate-500 transition hover:bg-slate-100 hover:text-slate-700 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                <x-icon name="bell" class="h-5 w-5" />
                @if ($unread > 0)
                    <span data-notification-badge
                          class="absolute -right-0.5 -top-0.5 flex h-4 min-w-[1rem] items-center justify-center rounded-full bg-rose-500 px-1 text-[10px] font-semibold leading-none text-white ring-2 ring-white">{{ $unread }}</span>
                @endif
            </button>

            <div id="notification-panel" class="absolute right-0 z-30 mt-2 hidden w-[calc(100vw-2rem)] max-w-sm overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-xl sm:w-96">
                <div class="flex items-center justify-between border-b border-slate-100 px-4 py-3">
                    <div class="flex items-center gap-2">
                        <h3 class="text-sm font-semibold text-slate-900">Notifications</h3>
                        <span class="rounded-full bg-indigo-50 px-2 py-0.5 text-xs font-medium text-indigo-600">
                            <span data-unread-count>{{ $unread }}</span> new
                        </span>
                    </div>
                    <button type="button" data-mark-all-read class="text-xs font-medium text-indigo-600 hover:underline">Mark all as read</button>
                </div>

                <div class="max-h-96 divide-y divide-slate-100 overflow-y-auto">
                    @forelse ($recentNotifications ?? [] as $notification)
                        <x-notification-item :notification="$notification" />
                    @empty
                        <p class="px-4 py-10 text-center text-sm text-slate-400">You're all caught up.</p>
                    @endforelse
                </div>

                <a href="{{ route('notifications.index') }}"
                   class="block border-t border-slate-100 px-4 py-3 text-center text-sm font-medium text-indigo-600 transition hover:bg-slate-50">
                    View all notifications
                </a>
            </div>
        </div>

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

<script>
    (function () {
        var button = document.getElementById('notification-button');
        var panel = document.getElementById('notification-panel');
        var userMenu = document.getElementById('user-menu');

        function closePanel() {
            panel.classList.add('hidden');
            button.setAttribute('aria-expanded', 'false');
        }

        button.addEventListener('click', function (event) {
            event.stopPropagation();
            if (userMenu) { userMenu.classList.add('hidden'); }
            var isOpen = panel.classList.toggle('hidden') === false;
            button.setAttribute('aria-expanded', isOpen ? 'true' : 'false');
        });

        panel.addEventListener('click', function (event) { event.stopPropagation(); });
        document.addEventListener('click', closePanel);
        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') { closePanel(); }
        });

        // "Mark all as read" only changes the screen for now (sample data, nothing is saved).
        document.querySelectorAll('[data-mark-all-read]').forEach(function (trigger) {
            trigger.addEventListener('click', function () {
                document.querySelectorAll('[data-unread-dot]').forEach(function (dot) { dot.classList.add('hidden'); });
                document.querySelectorAll('[data-notification-unread]').forEach(function (item) {
                    item.classList.remove('bg-indigo-50/60');
                    item.removeAttribute('data-notification-unread');
                });
                document.querySelectorAll('[data-notification-badge]').forEach(function (badge) { badge.classList.add('hidden'); });
                document.querySelectorAll('[data-unread-count]').forEach(function (counter) { counter.textContent = '0'; });
            });
        });
    })();
</script>
