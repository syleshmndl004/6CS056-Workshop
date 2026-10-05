@extends('layouts.app', ['title' => $student->name])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">{{ $student->name }}</h1>
            <p class="mt-1 text-sm text-zinc-600">{{ $student->email }}</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('students.edit', $student) }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Edit</a>
            <a href="{{ route('students.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold hover:bg-zinc-100">Back</a>
        </div>
    </div>

    <div class="rounded-md border border-zinc-200 bg-white p-6">
        <dl class="grid gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-zinc-500">Phone</dt>
                <dd class="mt-1 text-zinc-950">{{ $student->phone }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Date of Birth</dt>
                <dd class="mt-1 text-zinc-950">{{ $student->date_of_birth?->format('d M Y') ?? 'Not set' }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Age</dt>
                <dd class="mt-1 text-zinc-950">{{ $student->age ?? 'Not available' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-zinc-500">Address</dt>
                <dd class="mt-1 text-zinc-950">{{ $student->address ?? 'Not set' }}</dd>
            </div>
        </dl>

        <form method="POST" action="{{ route('students.destroy', $student) }}" class="mt-8" onsubmit="return confirm('Delete this student?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Delete Student</button>
        </form>
    </div>
@endsection
