@extends('layouts.app', ['title' => 'Create Course'])

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Create Course</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('courses.store') }}" class="rounded-md border border-zinc-200 bg-white p-6">
        @include('courses._form', ['buttonText' => 'Save Course'])
    </form>
@endsection
