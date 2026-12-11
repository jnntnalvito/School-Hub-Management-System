@extends('layouts.app')

@section('title', $isStudent ? 'My Teachers' : 'Teachers')

@section('content')
    <x-page-header :title="$isStudent ? 'My Teachers' : 'Teachers'"
                   :subtitle="$isStudent ? 'Teachers who teach your class.' : 'Manage teacher accounts and profiles.'">
        @can('teachers.create')
            <x-button :href="route('teachers.create')"><x-icon name="plus" class="h-4 w-4" /> Add teacher</x-button>
        @endcan
    </x-page-header>

    @unless ($isStudent)
        <form method="GET" action="{{ route('teachers.index') }}" class="mb-4 flex flex-wrap items-end gap-3">
            <x-field name="search" label="Search" :value="request('search')" placeholder="Name or employee number" />
            <x-button type="submit" variant="secondary">Filter</x-button>
        </form>
    @endunless

    <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-100 text-sm">
                <thead class="bg-slate-50 text-left text-xs font-medium uppercase tracking-wide text-slate-500">
                    <tr>
                        @unless ($isStudent)
                            <th class="px-4 py-3">Employee number</th>
                        @endunless
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        @if ($isStudent)
                            <th class="px-4 py-3">Teaches your class</th>
                        @else
                            <th class="px-4 py-3">Specialization</th>
                        @endif
                        <th class="px-4 py-3">Room</th>
                        @unless ($isStudent)
                            <th class="px-4 py-3 text-right">Actions</th>
                        @endunless
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse ($teachers as $teacher)
                        <tr class="hover:bg-slate-50/60">
                            @unless ($isStudent)
                                <td class="px-4 py-3 font-medium text-slate-900">{{ $teacher->employee_number }}</td>
                            @endunless
                            <td class="px-4 py-3 {{ $isStudent ? 'font-medium text-slate-900' : '' }}">{{ $teacher->user->name }}</td>
                            <td class="px-4 py-3 text-slate-500">{{ $teacher->user->email }}</td>
                            @if ($isStudent)
                                <td class="px-4 py-3">{{ $subjectsByTeacher->get($teacher->id, '-') }}</td>
                            @else
                                <td class="px-4 py-3">{{ $teacher->specialization ?? '-' }}</td>
                            @endif
                            <td class="px-4 py-3">{{ $teacher->room ?? '-' }}</td>
                            @unless ($isStudent)
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    @can('teachers.update')
                                        <a href="{{ route('teachers.edit', $teacher) }}" class="mr-3 inline-flex items-center gap-1 text-indigo-600 hover:underline"><x-icon name="edit" class="h-4 w-4" />Edit</a>
                                    @endcan
                                    @can('teachers.delete')
                                        <form method="POST" action="{{ route('teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirm('Delete this teacher? The login account is removed too.')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 text-rose-600 hover:underline"><x-icon name="trash" class="h-4 w-4" />Delete</button>
                                        </form>
                                    @endcan
                                </td>
                            @endunless
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-10 text-center text-slate-400">
                            {{ $isStudent ? 'No teachers are assigned to your class yet.' : 'No teachers found.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($teachers->hasPages())
            <div class="border-t border-slate-100 px-4 py-3">{{ $teachers->links() }}</div>
        @endif
    </div>
@endsection
