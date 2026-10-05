@extends('layouts.app', ['title' => 'Students'])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Students</h1>
            <p class="mt-1 text-sm text-zinc-600">{{ $students->total() }} student records</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex w-fit rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Add Student</a>
    </div>

    <div class="overflow-hidden rounded-md border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-100 text-left text-xs font-semibold uppercase text-zinc-600">
                    <tr>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3">Date of Birth</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-zinc-100">
                    @forelse ($students as $student)
                        <tr>
                            <td class="px-4 py-3 font-medium text-zinc-950">{{ $student->name }}</td>
                            <td class="px-4 py-3 text-zinc-700">{{ $student->email }}</td>
                            <td class="px-4 py-3 text-zinc-700">{{ $student->phone }}</td>
                            <td class="px-4 py-3 text-zinc-700">{{ $student->date_of_birth?->format('d M Y') ?? 'Not set' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('students.show', $student) }}" class="rounded-md border border-zinc-300 px-3 py-1.5 font-medium hover:bg-zinc-100">View</a>
                                    <a href="{{ route('students.edit', $student) }}" class="rounded-md border border-zinc-300 px-3 py-1.5 font-medium hover:bg-zinc-100">Edit</a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-zinc-600">No students found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="mt-6">
        {{ $students->links() }}
    </div>
@endsection
