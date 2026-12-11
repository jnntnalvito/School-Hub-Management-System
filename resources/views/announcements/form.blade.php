@extends('layouts.app')

@section('title', $announcement ? 'Edit announcement' : 'New announcement')

@section('content')
    <x-page-header :title="$announcement ? 'Edit announcement' : 'New announcement'" />

    <form method="POST" action="{{ $announcement ? route('announcements.update', $announcement) : route('announcements.store') }}"
          class="max-w-2xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($announcement)
            @method('PUT')
        @endif

        <div class="grid gap-5">
            <x-field name="title" label="Title" :value="$announcement?->title" required />
            <x-select name="category" label="Category" :options="$categories" :value="$announcement?->category" required />
            <div>
                <label for="body" class="mb-1 block text-sm font-medium text-slate-700">Message <span class="text-rose-500">*</span></label>
                <textarea id="body" name="body" rows="5" required
                          class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('body', $announcement?->body) }}</textarea>
                @error('body')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('information.index', ['tab' => 'announcements'])" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
