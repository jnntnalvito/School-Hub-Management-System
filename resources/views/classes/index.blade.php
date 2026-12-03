@extends('layouts.app')

@section('title', 'Classes')

@section('content')
    <x-page-header title="Classes" subtitle="Classes per academic year and their homeroom teachers.">
        @can('classes.create')
            <x-button :href="route('classes.create')"><x-icon name="plus" class="h-4 w-4" /> Add class</x-button>
        @endcan
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Class</th>
                        <th class="px-4 py-3">Level</th>
                        <th class="px-4 py-3">Academic year</th>
                        <th class="px-4 py-3">Homeroom teacher</th>
                        <th class="px-4 py-3">Students</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($classes as $class)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $class->name }}</td>
                            <td class="px-4 py-3">{{ $class->level }}</td>
                            <td class="px-4 py-3">{{ $class->academic_year }}</td>
                            <td class="px-4 py-3">{{ $class->homeroomTeacher?->user->name ?? '-' }}</td>
                            <td class="px-4 py-3">{{ $class->students_count }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('classes.update')
                                    <a href="{{ route('classes.edit', $class) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                                @endcan
                                @can('classes.delete')
                                    <form method="POST" action="{{ route('classes.destroy', $class) }}" class="inline" onsubmit="return confirm('Delete this class? Its schedules are deleted too; students become unassigned.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">No classes yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($classes->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $classes->links() }}</div>
        @endif
    </div>
@endsection
