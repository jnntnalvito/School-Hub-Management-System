@extends('layouts.app')

@section('title', 'Subjects')

@section('content')
    <x-page-header title="Subjects" subtitle="Subjects taught at your school.">
        @can('subjects.create')
            <x-button :href="route('subjects.create')"><x-icon name="plus" class="h-4 w-4" /> Add subject</x-button>
        @endcan
    </x-page-header>

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        <th class="px-4 py-3">Code</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Description</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($subjects as $subject)
                        <tr class="hover:bg-slate-50/60">
                            <td class="px-4 py-3 font-medium text-slate-900">{{ $subject->code }}</td>
                            <td class="px-4 py-3">{{ $subject->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $subject->description ?? '-' }}</td>
                            <td class="px-4 py-3 text-right whitespace-nowrap">
                                @can('subjects.update')
                                    <a href="{{ route('subjects.edit', $subject) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                                @endcan
                                @can('subjects.delete')
                                    <form method="POST" action="{{ route('subjects.destroy', $subject) }}" class="inline" onsubmit="return confirm('Delete this subject? Related schedules and grades are deleted too.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                    </form>
                                @endcan
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="px-4 py-10 text-center text-slate-400">No subjects yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($subjects->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $subjects->links() }}</div>
        @endif
    </div>
@endsection
