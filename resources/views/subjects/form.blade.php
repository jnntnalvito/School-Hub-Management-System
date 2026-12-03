@extends('layouts.app')

@section('title', $subject ? 'Edit subject' : 'Add subject')

@section('content')
    <x-page-header :title="$subject ? 'Edit subject' : 'Add subject'" />

    <form method="POST" action="{{ $subject ? route('subjects.update', $subject) : route('subjects.store') }}"
          class="max-w-2xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($subject)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-field name="code" label="Code" :value="$subject?->code" placeholder="e.g. MATH101" required />
            <x-field name="name" label="Name" :value="$subject?->name" required />
            <div class="md:col-span-2">
                <label for="description" class="mb-1 block text-sm font-medium text-slate-700">Description</label>
                <textarea id="description" name="description" rows="3"
                          class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('description', $subject?->description) }}</textarea>
                @error('description')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('subjects.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
