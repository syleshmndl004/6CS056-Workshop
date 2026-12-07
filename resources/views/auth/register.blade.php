@extends('layouts.app', ['title' => 'Register'])

@section('content')
    <div class="mx-auto max-w-md rounded-md border border-zinc-200 bg-white p-6">
        <h1 class="text-2xl font-semibold">Register</h1>
        <form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium">Name</label>
                <input id="name" name="name" type="text" value="{{ old('name') }}" required autocomplete="name" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2">
                @error('name')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="email" class="block text-sm font-medium">Email</label>
                <input id="email" name="email" type="email" value="{{ old('email') }}" required autocomplete="email" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2">
                @error('email')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password" class="block text-sm font-medium">Password</label>
                <input id="password" name="password" type="password" required autocomplete="new-password" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2">
                @error('password')
                    <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium">Confirm password</label>
                <input id="password_confirmation" name="password_confirmation" type="password" required autocomplete="new-password" class="mt-1 w-full rounded-md border border-zinc-300 px-3 py-2">
            </div>
            <button type="submit" class="w-full rounded-md bg-teal-700 px-4 py-2 font-semibold text-white hover:bg-teal-800">Create account</button>
        </form>
        <p class="mt-4 text-sm text-zinc-600">Already registered? <a href="{{ route('login') }}" class="font-medium text-teal-800 underline">Log in</a></p>
    </div>
@endsection
