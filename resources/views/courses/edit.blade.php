@extends('layouts.app', ['title' => 'Edit Course'])

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Course</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('courses.update', $course) }}" class="rounded-md border border-zinc-200 bg-white p-6">
        @method('PUT')
        @include('courses._form', ['buttonText' => 'Update Course'])
    </form>
@endsection
