@extends('layouts.app')

@section('title', $event ? 'Edit event' : 'Add event')

@section('content')
    <x-page-header :title="$event ? 'Edit event' : 'Add event'" />

    <form method="POST" action="{{ $event ? route('events.update', $event) : route('events.store') }}"
          class="max-w-2xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($event)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-field name="title" label="Title" :value="$event?->title" required class="md:col-span-2" />
            <x-field name="starts_at" label="Starts at" type="datetime-local" :value="$event?->starts_at?->format('Y-m-d\TH:i')" required />
            <x-field name="ends_at" label="Ends at" type="datetime-local" :value="$event?->ends_at?->format('Y-m-d\TH:i')" />
            <x-field name="location" label="Location" :value="$event?->location" />
            <x-select name="category" label="Category" :options="$categories" :value="$event?->category" required />
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('information.index', ['tab' => 'events'])" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
