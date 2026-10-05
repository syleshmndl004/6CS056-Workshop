@extends('layouts.app', ['title' => 'Create Student'])

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Create Student</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('students.store') }}" class="rounded-md border border-zinc-200 bg-white p-6">
        @include('students._form', ['buttonText' => 'Save Student'])
    </form>
@endsection
