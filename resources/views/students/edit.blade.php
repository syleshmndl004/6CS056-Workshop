@extends('layouts.app', ['title' => 'Edit Student'])

@section('content')
    <div class="mb-6">
        <h1 class="text-2xl font-semibold">Edit Student</h1>
    </div>

    @include('partials.errors')

    <form method="POST" action="{{ route('students.update', $student) }}" class="rounded-md border border-zinc-200 bg-white p-6">
        @method('PUT')
        @include('students._form', ['buttonText' => 'Update Student'])
    </form>
@endsection
