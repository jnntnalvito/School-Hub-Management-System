@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <x-page-header title="Students" subtitle="Manage student accounts and profiles.">
        @can('students.export')
            <x-button :href="route('students.export')" variant="secondary"><x-icon name="download" class="h-4 w-4" /> Export Excel</x-button>
        @endcan
        @can('students.create')
            <x-button :href="route('students.create')"><x-icon name="plus" class="h-4 w-4" /> Add student</x-button>
        @endcan
    </x-page-header>

    <div class="mb-4 flex flex-wrap items-end gap-4">
        <form method="GET" action="{{ route('students.index') }}" class="flex flex-wrap items-end gap-3">
            <x-field name="search" label="Search" :value="request('search')" placeholder="Name, email or number" />
            <x-select name="class_id" label="Class" :options="$classOptions" :value="request('class_id')" placeholder="All classes" />
            <x-button type="submit" variant="secondary">Filter</x-button>
        </form>

        @can('students.import')
            <form method="POST" action="{{ route('students.import') }}" enctype="multipart/form-data" class="flex items-end gap-2 sm:ml-auto">
                @csrf
                <div>
                    <label for="file" class="mb-1 block text-sm font-medium text-slate-700">Import (.xlsx, .csv)</label>
                    <input id="file" type="file" name="file" accept=".xlsx,.xls,.csv" required class="block text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-slate-100 file:px-3 file:py-2 file:text-sm file:font-medium file:text-slate-700">
                </div>
                <x-button type="submit"><x-icon name="upload" class="h-4 w-4" /> Import</x-button>
            </form>
        @endcan
    </div>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Student number</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($students as $student)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $student->student_number }}</td>
                            <td class="px-4 py-3">{{ $student->user->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $student->user->email }}</td>
                            <td class="px-4 py-3">{{ $student->schoolClass?->name ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('students.update')
                                    <a href="{{ route('students.edit', $student) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                                @endcan
                                @can('students.delete')
                                    <form method="POST" action="{{ route('students.destroy', $student) }}" class="inline" onsubmit="return confirm('Delete this student? The login account is removed too.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="px-4 py-10 text-center text-slate-400">No students found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($students->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $students->links() }}</div>
        @endif
    </div>

    @can('students.import')
        <p class="mt-3 text-xs text-slate-400">Import columns (first row): name, email, student_number, class, gender, birth_date</p>
    @endcan
@endsection
