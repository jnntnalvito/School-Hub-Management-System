@extends('layouts.app')

@section('title', $teacher ? 'Edit teacher' : 'Add teacher')

@section('content')
    <x-page-header :title="$teacher ? 'Edit teacher' : 'Add teacher'" subtitle="Account details and teacher profile." />

    <form method="POST" action="{{ $teacher ? route('teachers.update', $teacher) : route('teachers.store') }}"
          class="max-w-3xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($teacher)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-field name="name" label="Full name" :value="$teacher?->user->name" required />
            <x-field name="email" label="Email" type="email" :value="$teacher?->user->email" required />
            <x-field name="employee_number" label="Employee number" :value="$teacher?->employee_number" required />
            <x-field name="specialization" label="Specialization" :value="$teacher?->specialization" />
            <x-field name="room" label="Room" :value="$teacher?->room" />
            <x-select name="gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female']" :value="$teacher?->user->gender?->value" placeholder="Not specified" />
            <x-field name="phone" label="Phone" :value="$teacher?->user->phone" />
            <x-field name="password" label="Password" type="password"
                     :hint="$teacher ? 'Leave empty to keep the current password.' : 'Optional. If empty, a random password is generated.'" />
            <div class="md:col-span-2">
                <label for="address" class="mb-1 block text-sm font-medium text-slate-700">Address</label>
                <textarea id="address" name="address" rows="3"
                          class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('address', $teacher?->user->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('teachers.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
