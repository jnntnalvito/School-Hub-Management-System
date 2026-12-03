<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sign in · {{ config('app.name', 'School Hub') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-50 font-sans text-slate-800 antialiased">
    <div class="grid min-h-screen lg:grid-cols-2">

        {{-- Brand panel --}}
        <div class="relative hidden overflow-hidden bg-[linear-gradient(135deg,#4f46e5,#6366f1,#8b5cf6)] p-12 text-white lg:flex lg:flex-col lg:justify-between">
            <div class="flex items-center gap-3">
                <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-white/20">
                    <x-icon name="grid" class="h-5 w-5" />
                </span>
                <span class="text-xl font-semibold">schoolhub</span>
            </div>

            <div>
                <h2 class="text-4xl font-semibold leading-tight">Everything your school needs, in one place.</h2>
                <p class="mt-4 max-w-md text-indigo-100">Students, teachers, classes, attendance and grades, managed with simple, secure tools.</p>
            </div>

            <p class="text-sm text-indigo-100">&copy; {{ date('Y') }} {{ config('app.name', 'School Hub') }}</p>

            <div class="pointer-events-none absolute -right-24 -top-24 h-72 w-72 rounded-full bg-white/10"></div>
            <div class="pointer-events-none absolute -bottom-32 -left-16 h-80 w-80 rounded-full bg-white/10"></div>
        </div>

        {{-- Form panel --}}
        <div class="flex items-center justify-center px-6 py-12">
            <div class="w-full max-w-sm">
                <div class="mb-8 flex items-center gap-3 lg:hidden">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-indigo-500 text-white">
                        <x-icon name="grid" class="h-5 w-5" />
                    </span>
                    <span class="text-xl font-semibold text-slate-900">schoolhub</span>
                </div>

                <h1 class="text-2xl font-semibold text-slate-900">Welcome back</h1>
                <p class="mt-1 text-sm text-slate-500">Sign in to continue to your workspace.</p>

                <form method="POST" action="{{ route('login') }}" class="mt-8 space-y-5">
                    @csrf

                    <div>
                        <label for="email" class="mb-1 block text-sm font-medium text-slate-700">Email</label>
                        <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                               class="block w-full rounded-lg border bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200 {{ $errors->has('email') ? 'border-rose-400' : 'border-slate-300' }}">
                        @error('email')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="mb-1 block text-sm font-medium text-slate-700">Password</label>
                        <input id="password" name="password" type="password" required autocomplete="current-password"
                               class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2.5 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">
                        @error('password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <label class="flex items-center gap-2 text-sm text-slate-600">
                        <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded border-slate-300 text-indigo-600">
                        Remember me
                    </label>

                    <button type="submit" class="w-full rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700">
                        Sign in
                    </button>
                </form>

                @if (app()->environment('local'))
                    <p class="mt-8 rounded-lg bg-slate-100 p-3 text-xs text-slate-500">
                        Demo (local only): <span class="font-medium text-slate-700">admin@schoolhub.test</span> / <span class="font-medium text-slate-700">password</span>
                    </p>
                @endif
            </div>
        </div>
    </div>
</body>
</html>
