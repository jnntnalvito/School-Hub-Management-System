@extends('layouts.app')

@section('title', $student ? 'Edit student' : 'Add student')

@section('content')
    <x-page-header :title="$student ? 'Edit student' : 'Add student'" subtitle="Account details and student profile." />

    <form method="POST" action="{{ $student ? route('students.update', $student) : route('students.store') }}"
          class="max-w-3xl rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
        @csrf
        @if ($student)
            @method('PUT')
        @endif

        <div class="grid gap-5 md:grid-cols-2">
            <x-field name="name" label="Full name" :value="$student?->user->name" required />
            <x-field name="email" label="Email" type="email" :value="$student?->user->email" required />
            <x-field name="student_number" label="Student number" :value="$student?->student_number" required />
            <x-select name="class_id" label="Class" :options="$classOptions" :value="$student?->class_id" placeholder="No class" />
            <x-select name="gender" label="Gender" :options="['male' => 'Male', 'female' => 'Female']" :value="$student?->user->gender?->value" placeholder="Not specified" />
            <x-field name="birth_date" label="Birth date" type="date" :value="$student?->birth_date?->toDateString()" />
            <x-field name="phone" label="Phone" :value="$student?->user->phone" />
            <x-field name="password" label="Password" type="password"
                     :hint="$student ? 'Leave empty to keep the current password.' : 'Optional. If empty, a random password is generated.'" />
            <div class="md:col-span-2">
                <label for="address" class="mb-1 block text-sm font-medium text-slate-700">Address</label>
                <textarea id="address" name="address" rows="3"
                          class="block w-full rounded-lg border border-slate-300 bg-white px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-200">{{ old('address', $student?->user->address) }}</textarea>
                @error('address')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="mt-6 flex items-center gap-3">
            <x-button type="submit">Save</x-button>
            <x-button :href="route('students.index')" variant="secondary">Cancel</x-button>
        </div>
    </form>
@endsection
