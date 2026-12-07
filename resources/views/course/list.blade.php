@extends('layouts.app', ['title' => 'Courses'])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Courses</h1>
            <p class="mt-1 text-sm text-zinc-600">{{ $courses->total() }} course records</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex w-fit rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Add Course</a>
    </div>

    <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
        @forelse ($courses as $course)
            <article class="rounded-md border border-zinc-200 bg-white p-5">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h2 class="font-semibold">{{ $course->name }}</h2>
                        <p class="mt-1 text-sm text-zinc-600">{{ $course->duration }} weeks</p>
                    </div>
                    <span class="rounded-md px-2 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-800' : 'bg-zinc-100 text-zinc-600' }}">
                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                    </span>
                </div>

                <dl class="mt-5 grid grid-cols-2 gap-4 text-sm">
                    <div>
                        <dt class="text-zinc-500">Difficulty</dt>
                        <dd class="mt-1 font-medium">{{ $course->difficulty }}</dd>
                    </div>
                    <div>
                        <dt class="text-zinc-500">Fee</dt>
                        <dd class="mt-1 font-medium">£{{ number_format((float) $course->fee, 2) }}</dd>
                    </div>
                </dl>

                <div class="mt-5 flex flex-wrap gap-2">
                    <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-medium hover:bg-zinc-100">View</a>
                    @can('manage-course', $course)
                        <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-zinc-300 px-3 py-1.5 text-sm font-medium hover:bg-zinc-100">Edit</a>
                    @endcan
                </div>
            </article>
        @empty
            <div class="rounded-md border border-zinc-200 bg-white p-8 text-center text-zinc-600 md:col-span-2 xl:col-span-3">
                No courses found.
            </div>
        @endforelse
    </div>

    <div class="mt-6">
        {{ $courses->links() }}
    </div>
@endsection
