@extends('layouts.app')

@section('title', 'Help Center')

@section('content')
    <div class="mx-auto max-w-5xl space-y-8 py-2">

        {{-- Page title --}}
        <div>
            <h1 class="text-3xl font-bold tracking-tight text-slate-900">Help Center</h1>
            <p class="mt-2 max-w-2xl text-sm text-slate-500">
                Find answers to common questions, or get in touch with the school administrator.
            </p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">

            {{-- Contact Admin --}}
            <section class="h-fit rounded-2xl border border-slate-200 bg-white p-6 shadow-sm lg:col-span-1">
                <div class="flex items-center gap-3">
                    <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-indigo-50 text-indigo-600">
                        <svg class="h-6 w-6" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2" />
                            <circle cx="12" cy="7" r="4" />
                        </svg>
                    </span>
                    <div>
                        <h2 class="font-semibold text-slate-900">Contact Admin</h2>
                        <p class="text-xs text-slate-500">We usually reply within one working day.</p>
                    </div>
                </div>

                <ul class="mt-6 space-y-5 text-sm">
                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M4 4h16a2 2 0 0 1 2 2v12a2 2 0 0 1-2 2H4a2 2 0 0 1-2-2V6a2 2 0 0 1 2-2z" />
                            <polyline points="22,6 12,13 2,6" />
                        </svg>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Email</p>
                            <a href="mailto:admin@schoolhub.test" class="font-medium text-indigo-600 hover:text-indigo-700 hover:underline">admin@schoolhub.test</a>
                        </div>
                    </li>

                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72c.127.96.361 1.903.7 2.81a2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45c.907.339 1.85.573 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Phone</p>
                            <a href="tel:+6281200000000" class="font-medium text-slate-800 hover:text-indigo-600">+62 812-0000-0000</a>
                        </div>
                    </li>

                    <li class="flex gap-3">
                        <svg class="mt-0.5 h-5 w-5 shrink-0 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="12" cy="12" r="10" />
                            <polyline points="12 6 12 12 16 14" />
                        </svg>
                        <div>
                            <p class="text-xs font-medium uppercase tracking-wide text-slate-400">Working hours</p>
                            <p class="font-medium text-slate-800">Mon - Fri, 07:30 - 16:00</p>
                            <p class="text-slate-500">Sat, 08:00 - 12:00</p>
                        </div>
                    </li>
                </ul>

                <a href="mailto:admin@schoolhub.test?subject=School%20Hub%20support"
                   class="mt-6 flex w-full items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-medium text-white shadow-sm transition hover:bg-indigo-700">
                    Send an email
                </a>
            </section>

            {{-- FAQ --}}
            <section class="lg:col-span-2">
                <h2 class="text-lg font-semibold text-slate-900">Frequently asked questions</h2>
                <p class="mt-1 text-sm text-slate-500">Click a question to see the answer.</p>

                <div class="mt-4 space-y-3">

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:border-indigo-200 open:ring-1 open:ring-indigo-100">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                            How do I reset my password?
                            <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-180 group-open:text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Ask the school administrator to reset your password, and change it after your first sign in.
                            Send your name and class to <a href="mailto:admin@schoolhub.test" class="font-medium text-indigo-600 hover:underline">admin@schoolhub.test</a>.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:border-indigo-200 open:ring-1 open:ring-indigo-100">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                            Where can I see my class schedule?
                            <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-180 group-open:text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Open <span class="font-medium text-slate-800">Schedules</span> in the sidebar. Lessons are listed per class with the day,
                            time, subject, teacher and room.
                        </p>
                    </details>

                    <details class="group rounded-2xl border border-slate-200 bg-white p-5 shadow-sm open:border-indigo-200 open:ring-1 open:ring-indigo-100">
                        <summary class="flex cursor-pointer list-none items-center justify-between gap-4 text-sm font-semibold text-slate-900 [&::-webkit-details-marker]:hidden">
                            Who do I contact if my profile or grade data is wrong?
                            <svg class="h-5 w-5 shrink-0 text-slate-400 transition-transform group-open:rotate-180 group-open:text-indigo-600" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <polyline points="6 9 12 15 18 9" />
                            </svg>
                        </summary>
                        <p class="mt-3 text-sm leading-relaxed text-slate-600">
                            Profile details are managed by the school administrator, and grades by your subject teacher.
                            Send an email with your name, class and a short description of the problem.
                        </p>
                    </details>

                </div>
            </section>
        </div>
    </div>
@endsection