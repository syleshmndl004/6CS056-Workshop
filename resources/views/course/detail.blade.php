@extends('layouts.app', ['title' => $course->name])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">{{ $course->name }}</h1>
            <p class="mt-1 text-sm text-gray-600">{{ $course->difficulty }} difficulty</p>
        </div>
        <div class="flex flex-wrap gap-2">
            @can('manage-course', $course)
                <a href="{{ route('courses.edit', $course) }}" class="inline-flex min-h-11 items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Edit</a>
            @endcan
            <a href="{{ route('courses.index') }}" class="inline-flex min-h-11 items-center justify-center rounded-md border border-gray-300 bg-white px-5 py-2.5 text-sm font-semibold text-gray-800 transition hover:bg-gray-100">Back</a>
        </div>
    </div>

    <div class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid gap-5 md:grid-cols-2">
            <div>
                <dt class="text-sm font-medium text-gray-500">Duration</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->duration }} weeks</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Fee</dt>
                <dd class="mt-1 font-medium text-gray-900">£{{ number_format((float) $course->fee, 2) }}</dd>
            </div>
            <div>
                <dt class="text-sm font-medium text-gray-500">Status</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->is_active ? 'Active' : 'Inactive' }}</dd>
            </div>
            <div class="md:col-span-2">
                <dt class="text-sm font-medium text-gray-500">Description</dt>
                <dd class="mt-1 font-medium text-gray-900">{{ $course->description ?? 'Not set' }}</dd>
            </div>
        </dl>

        @can('manage-course', $course)
            <form method="POST" action="{{ route('courses.destroy', $course) }}" class="mt-8" onsubmit="return confirm('Delete this course?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="inline-flex min-h-11 cursor-pointer items-center justify-center rounded-md border border-red-300 px-5 py-2.5 text-sm font-semibold text-red-700 transition hover:bg-red-50">Delete Course</button>
            </form>
        @endcan
    </div>
@endsection
