@extends('layouts.app')

@section('title', 'Notifications')

@section('content')
    {{-- Sample data for now: see App\Services\NotificationService. --}}
    <div class="mx-auto max-w-3xl">
        <x-page-header title="Notifications" subtitle="Updates about announcements, grades, schedules and attendance.">
            <button type="button" data-mark-all-read
                    class="inline-flex items-center gap-2 rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-medium text-slate-700 shadow-sm transition hover:bg-slate-50">
                <x-icon name="check-circle" class="h-4 w-4" />
                Mark all as read
            </button>
        </x-page-header>

        <p class="mb-4 text-sm text-slate-500">
            You have <span data-unread-count class="font-semibold text-indigo-600">{{ $unreadCount }}</span> unread notifications.
        </p>

        <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
            <div class="divide-y divide-slate-100">
                @forelse ($notifications as $notification)
                    <x-notification-item :notification="$notification" />
                @empty
                    <div class="px-4 py-12 text-center text-sm text-slate-400">You're all caught up. No notifications yet.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
