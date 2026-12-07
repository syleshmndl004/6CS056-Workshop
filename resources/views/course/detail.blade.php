@extends('layouts.app', ['title' => $course->name])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">{{ $course->name }}</h1>
            <p class="mt-1 text-sm text-zinc-600">{{ $course->difficulty }} difficulty</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Edit</a>
            @endcan
            <a href="{{ route('courses.index') }}" class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-semibold hover:bg-zinc-100">Back</a>
        </div>
    </div>

    <div class="rounded-md border border-zinc-200 bg-white p-6">
        <dl class="grid gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-zinc-500">Duration</dt>
                <dd class="mt-1 text-zinc-950">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Fee</dt>
                <dd class="mt-1 text-zinc-950">£{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-zinc-500">Status</dt>
                <dd class="mt-1 text-zinc-950">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-zinc-500">Description</dt>
                <dd class="mt-1 text-zinc-950">{{ $course->description ?? 'Not set' }}</dd>
            </div>
        </dl>

        @can('manage-course', $course)
            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="mt-8" onsubmit="return confirm('Delete this course?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-red-300 px-4 py-2 text-sm font-semibold text-red-700 hover:bg-red-50">Delete Course</button>
            </form>
        @endcan
    </div>
@endsection
