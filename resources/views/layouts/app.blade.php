<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ?? 'Training Institute' }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="flex min-h-screen flex-col bg-gray-50 text-gray-950 antialiased">
        <header class="bg-gray-900 text-white shadow-sm">
            <nav class="mx-auto flex w-full max-w-7xl flex-col gap-3 px-4 py-4 sm:flex-row sm:items-center sm:justify-between sm:gap-6 lg:px-8">
                <a href="{{ route('home') }}" class="text-xl font-bold tracking-tight hover:text-blue-200">Training Institute</a>

                <div class="flex flex-wrap items-center gap-1 text-sm font-medium">
                    @auth
                        <a href="{{ route('students.index') }}" class="rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('students.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Students</a>
                        <a href="{{ route('courses.index') }}" class="rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('courses.*') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Courses</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="cursor-pointer rounded-md px-3 py-2 text-gray-200 transition hover:bg-gray-800 hover:text-white">Log Out</button>
                        </form>
                    @endauth
                    @guest
                        <a href="{{ route('register') }}" class="rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('register') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Register</a>
                        <a href="{{ route('login') }}" class="rounded-md px-3 py-2 transition hover:bg-gray-800 {{ request()->routeIs('login') ? 'bg-gray-700 text-white' : 'text-gray-200' }}">Login</a>
                    @endguest
                </div>
            </nav>
        </header>

        <main class="mx-auto w-full max-w-7xl flex-1 px-4 py-8 sm:py-10 lg:px-8">
            @if (session('success'))
                <div role="status" class="mb-6 rounded-lg border border-green-200 bg-green-50 px-4 py-3 text-sm font-medium text-green-900">
                    {{ session('success') }}
                </div>
            @endif

            @yield('content')
        </main>
        @include('partials.footer')
        @stack('scripts')
    </body>
</html>
