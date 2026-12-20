@extends('layouts.app', ['title' => 'Create Course'])

@section('content')
    <div class="mx-auto mb-6 max-w-3xl">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Create Course</h1>
        <p class="mt-2 text-sm text-gray-600">Add a course to the training institute catalogue.</p>
    </div>

    <div class="mx-auto max-w-3xl">
        @include('partials.errors')

        <form method="POST" action="{{ route('courses.store') }}" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            @include('course._form', ['buttonText' => 'Save Course'])
        </form>
    </div>
@endsection
