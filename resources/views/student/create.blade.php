@extends('layouts.app', ['title' => 'Create Student'])

@section('content')
    <div class="mx-auto mb-6 max-w-3xl">
        <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Create Student</h1>
        <p class="mt-2 text-sm text-gray-600">Add a student to the training institute records.</p>
    </div>

    <div class="mx-auto max-w-3xl">
        @include('partials.errors')

        <form method="POST" action="{{ route('students.store') }}" class="rounded-xl border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
            @include('student._form', ['buttonText' => 'Save Student'])
        </form>
    </div>
@endsection
