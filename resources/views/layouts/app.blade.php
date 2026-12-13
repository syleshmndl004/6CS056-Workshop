<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Training Institute' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-zinc-50 text-zinc-950 antialiased">
        <div class="border-b border-zinc-200 bg-white">
            <nav class="mx-auto flex max-w-6xl flex-col gap-4 px-4 py-4 sm:flex-row sm:items-center sm:justify-between lg:px-6">
                <a href="{{ route('home') }}" class="text-lg font-semibold">Training Institute</a>

                <div class="flex flex-wrap gap-2 text-sm font-medium">
                    @auth
                        <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('students.*') ? 'bg-teal-700 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">Students</a>
                        <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('courses.*') ? 'bg-teal-700 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">Courses</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="rounded-md px-3 py-2 text-zinc-700 hover:bg-zinc-100">Log Out</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('register') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('register') ? 'bg-teal-700 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">Register</a>
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 {{ request()->routeIs('login') ? 'bg-teal-700 text-white' : 'text-zinc-700 hover:bg-zinc-100' }}">Login</a>
                    @endguest
                </div>
            </nav>
        </div>

        <main class="mx-auto max-w-6xl px-4 py-8 lg:px-6">
            @if (session('success'))
                <div class="mb-6 rounded-md border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-900">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
        @stack('scripts')
    </body>
</html>
