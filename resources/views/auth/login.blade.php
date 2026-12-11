<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Sign in · {{ config('app.name', 'School Hub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800&display=swap" rel="stylesheet">

    {{-- @vite('resources/css/app.css') --}}
<link rel="stylesheet" href="/build/assets/app-BNx4uIJ4.css">
<script src="/build/assets/app-Bwn9szyo.js" defer></script>
</head>
<body class="bg-white font-sans text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- ============ LEFT: illustration ============ --}}
        <section class="relative hidden overflow-hidden bg-[linear-gradient(135deg,#0b1f5c_0%,#1d4ed8_55%,#38bdf8_100%)] text-white lg:flex lg:flex-col lg:justify-between lg:p-12">

            {{-- Dotted texture --}}
            <svg class="pointer-events-none absolute inset-0 h-full w-full opacity-[0.07]" aria-hidden="true">
                <defs>
                    <pattern id="dots" width="24" height="24" patternUnits="userSpaceOnUse">
                        <circle cx="2" cy="2" r="1.5" fill="white" />
                    </pattern>
                </defs>
                <rect width="100%" height="100%" fill="url(#dots)" />
            </svg>

            {{-- Soft glows --}}
            <div class="pointer-events-none absolute -right-24 -top-24 h-80 w-80 rounded-full bg-sky-300/30 blur-3xl"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-20 h-96 w-96 rounded-full bg-blue-950/50 blur-3xl"></div>

            {{-- Large faint emoji in the background --}}
            <span class="pointer-events-none absolute right-8 top-28 rotate-12 select-none text-9xl opacity-10" aria-hidden="true">🎓</span>
            <span class="pointer-events-none absolute -left-4 top-1/2 -rotate-12 select-none text-9xl opacity-10" aria-hidden="true">📚</span>

            {{-- Brand --}}
            <div class="relative z-10 flex items-center gap-3">
                <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-white/15 text-2xl ring-1 ring-white/30 backdrop-blur-md">🏫</span>
                <span class="text-xl font-bold tracking-tight">schoolhub</span>
            </div>

            {{-- Headline --}}
            <div class="relative z-10">
                <h1 class="max-w-md text-5xl font-extrabold leading-tight tracking-tight">Welcome to School Hub</h1>
                <p class="mt-4 max-w-md text-lg text-blue-100">Your all-in-one school management system.</p>

                <div class="mt-8 flex flex-wrap gap-2 text-sm">
                    <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Attendance</span>
                    <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Grades</span>
                    <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Schedules</span>
                    <span class="rounded-full bg-white/15 px-3 py-1 ring-1 ring-white/25">Reports</span>
                </div>
            </div>

            {{-- Staggered emoji tiles --}}
            <div class="relative z-10 grid max-w-md grid-cols-4 gap-4">
                <div class="flex aspect-square items-center justify-center rounded-2xl bg-white/15 text-4xl shadow-lg ring-1 ring-white/25 backdrop-blur-md transition hover:-translate-y-1">🎓</div>
                <div class="mt-6 flex aspect-square items-center justify-center rounded-2xl bg-white/15 text-4xl shadow-lg ring-1 ring-white/25 backdrop-blur-md transition hover:-translate-y-1">📚</div>
                <div class="flex aspect-square items-center justify-center rounded-2xl bg-white/15 text-4xl shadow-lg ring-1 ring-white/25 backdrop-blur-md transition hover:-translate-y-1">🏫</div>
                <div class="mt-6 flex aspect-square items-center justify-center rounded-2xl bg-white/15 text-4xl shadow-lg ring-1 ring-white/25 backdrop-blur-md transition hover:-translate-y-1">✏️</div>
            </div>
        </section>

        {{-- ============ RIGHT: login form ============ --}}
        <section class="flex items-center justify-center px-6 py-12 sm:px-12">
            <div class="w-full max-w-md">

                {{-- Brand (mobile only) --}}
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-600 text-2xl">🏫</span>
                    <span class="text-xl font-bold tracking-tight text-slate-900">schoolhub</span>
                </div>

                <h2 class="text-3xl font-bold tracking-tight text-slate-900">Sign in</h2>
                <p class="mt-2 text-sm text-slate-500">Welcome back! Please enter your details.</p>

                @if (session('status'))
                    <div class="mt-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('status') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    {{-- Email --}}
                    <div>
                        <label for="email" class="mb-1.5 block text-sm font-medium text-slate-700">Email</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                                <polyline points="22,6 12,13 2,6" />
                            </svg>
                            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                                   placeholder="you@school.com"
                                   class="block w-full rounded-xl border bg-white py-3 pl-11 pr-4 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-4 {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}">
                        </div>
                        @error('email')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Password --}}
                    <div>
                        <label for="password" class="mb-1.5 block text-sm font-medium text-slate-700">Password</label>
                        <div class="relative">
                            <svg class="pointer-events-none absolute left-3 top-1/2 h-5 w-5 -translate-y-1/2 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="11" width="18" height="11" rx="2" />
                                <path d="M7 11V7a5 5 0 0 1 10 0v4" />
                            </svg>
                            <input id="password" name="password" type="password" required autocomplete="current-password"
                                   placeholder="••••••••"
                                   class="block w-full rounded-xl border bg-white py-3 pl-11 pr-16 text-sm text-slate-900 shadow-sm placeholder:text-slate-400 focus:outline-none focus:ring-4 {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-100' : 'border-slate-300 focus:border-blue-500 focus:ring-blue-100' }}">
                            <button type="button" id="toggle-password" class="absolute right-3 top-1/2 -translate-y-1/2 text-xs font-medium text-slate-500 hover:text-blue-600">Show</button>
                        </div>
                        @error('password')
                            <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Remember me + forgot password --}}
                    <div class="flex items-center justify-between">
                        <label for="remember" class="flex items-center gap-2 text-sm text-slate-600">
                            <input id="remember" name="remember" type="checkbox" value="1" class="h-4 w-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
                            Remember me
                        </label>

                        @if (Route::has('password.request'))
                            <a href="{{ route('password.request') }}" class="text-sm font-medium text-blue-600 hover:text-blue-700 hover:underline">Forgot password?</a>
                        @endif
                    </div>

                    {{-- Submit --}}
                    <button type="submit"
                            class="w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-blue-600/30 transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200">
                        Sign In
                    </button>
                </form>

                {{-- Quick login (demo). Shown only in the local environment. --}}
                @if (app()->environment('local'))
                    <div class="mt-8">
                        <div class="flex items-center gap-3">
                            <span class="h-px flex-1 bg-slate-200"></span>
                            <span class="text-xs font-medium uppercase tracking-wider text-slate-400">Quick login (demo)</span>
                            <span class="h-px flex-1 bg-slate-200"></span>
                        </div>

                        <div class="mt-4 grid grid-cols-3 gap-3">
                            <button type="button" data-quick-login data-email="admin@schoolhub.test" data-password="password"
                                    class="flex flex-col items-center gap-1 rounded-xl border border-slate-200 bg-white px-2 py-3 text-xs font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                <span class="text-xl">🛡️</span>
                                Login as Admin
                            </button>
                            <button type="button" data-quick-login data-email="alice.johnson@schoolhub.test" data-password="password"
                                    class="flex flex-col items-center gap-1 rounded-xl border border-slate-200 bg-white px-2 py-3 text-xs font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                <span class="text-xl">👩‍🏫</span>
                                Login as Teacher
                            </button>
                            <button type="button" data-quick-login data-email="emma.wilson@schoolhub.test" data-password="password"
                                    class="flex flex-col items-center gap-1 rounded-xl border border-slate-200 bg-white px-2 py-3 text-xs font-medium text-slate-700 transition hover:border-blue-300 hover:bg-blue-50 hover:text-blue-700">
                                <span class="text-xl">🎒</span>
                                Login as Student
                            </button>
                        </div>
                    </div>
                @endif

                <p class="mt-10 text-center text-xs text-slate-400">&copy; {{ date('Y') }} {{ config('app.name', 'School Hub') }}. All rights reserved.</p>
            </div>
        </section>
    </div>

    <script>
        // Quick login: fill the form with the demo account (then press "Sign In").
        document.querySelectorAll('[data-quick-login]').forEach(function (button) {
            button.addEventListener('click', function () {
                document.getElementById('email').value = button.dataset.email;
                document.getElementById('password').value = button.dataset.password;
            });
        });

        // Show / hide password.
        var toggle = document.getElementById('toggle-password');
        var password = document.getElementById('password');
        toggle.addEventListener('click', function () {
            var visible = password.type === 'text';
            password.type = visible ? 'password' : 'text';
            toggle.textContent = visible ? 'Show' : 'Hide';
        });
    </script>
</body>
</html>