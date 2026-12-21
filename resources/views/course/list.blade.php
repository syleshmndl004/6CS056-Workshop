@extends('layouts.app', ['title' => 'Courses'])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-bold tracking-tight text-gray-900 sm:text-3xl">Courses</h1>
            <p class="mt-1 text-sm text-gray-600"><span id="course-count">{{ $courses->total() }}</span> course records</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex min-h-11 w-fit items-center justify-center rounded-md bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">Add Course</a>
    </div>

    <div class="mb-5">
        <label for="course-search" class="block text-sm font-medium text-gray-700">Search Courses</label>
        <input id="course-search" type="search" placeholder="Search by course name..." class="mt-1 w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2.5 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20">
        <p id="course-search-error" class="mt-2 text-sm text-red-700" role="alert"></p>
    </div>

    <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[700px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-100 text-xs font-semibold uppercase text-gray-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Duration</th>
                        <th class="px-4 py-3">Fee</th>
                        <th class="px-4 py-3">Difficulty</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="course-results" class="divide-y divide-gray-100">
                    @forelse ($courses as $course)
                        <tr class="transition hover:bg-gray-50">
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->id }}</td>
                            <td class="whitespace-nowrap px-4 py-3 font-medium">{{ $course->name }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->duration }} weeks</td>
                            <td class="whitespace-nowrap px-4 py-3">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                            <td class="whitespace-nowrap px-4 py-3">{{ $course->difficulty }}</td>
                            <td class="whitespace-nowrap px-4 py-3">
                                <div class="flex justify-end gap-2">
                                    <a href="{{ route('courses.show', $course) }}" class="rounded-md border border-gray-300 px-3 py-1.5 font-medium transition hover:bg-gray-100">View</a>
                                    @can('manage-course', $course)
                                        <a href="{{ route('courses.edit', $course) }}" class="rounded-md border border-gray-300 px-3 py-1.5 font-medium transition hover:bg-gray-100">Edit</a>
                                        <form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete this course?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="cursor-pointer rounded-md border border-red-300 px-3 py-1.5 font-medium text-red-700 transition hover:bg-red-50">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-600">No courses found.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div id="course-pagination" class="mt-6">
        {{ $courses->links() }}
    </div>
@endsection

@push('scripts')
    <script>
        const courseSearchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const courseSearchError = document.querySelector('#course-search-error');
        const courseCount = document.querySelector('#course-count');
        const coursePagination = document.querySelector('#course-pagination');
        const courseSearchUrl = @json(route('courses.search'));
        const courseShowUrl = @json(route('courses.show', ['course' => '__COURSE_ID__']));
        const courseEditUrl = @json(route('courses.edit', ['course' => '__COURSE_ID__']));
        const courseDeleteUrl = @json(route('courses.destroy', ['course' => '__COURSE_ID__']));
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.content ?? '';
        let courseSearchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function courseUrl(template, id) {
            return template.replace('__COURSE_ID__', encodeURIComponent(id));
        }

        function buildCourseRow(course) {
            const id = escapeHtml(course.id);
            const showUrl = courseUrl(courseShowUrl, course.id);
            const editUrl = courseUrl(courseEditUrl, course.id);
            const deleteUrl = courseUrl(courseDeleteUrl, course.id);

            return `
                <tr class="transition hover:bg-gray-50">
                    <td class="whitespace-nowrap px-4 py-3">${id}</td>
                    <td class="whitespace-nowrap px-4 py-3 font-medium">${escapeHtml(course.name)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.duration)} weeks</td>
                    <td class="whitespace-nowrap px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="whitespace-nowrap px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="whitespace-nowrap px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="${showUrl}" class="rounded-md border border-gray-300 px-3 py-1.5 font-medium transition hover:bg-gray-100">View</a>
                            <a href="${editUrl}" class="rounded-md border border-gray-300 px-3 py-1.5 font-medium transition hover:bg-gray-100">Edit</a>
                            <form method="POST" action="${deleteUrl}" onsubmit="return confirm('Delete this course?')">
                                <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class="cursor-pointer rounded-md border border-red-300 px-3 py-1.5 font-medium text-red-700 transition hover:bg-red-50">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            courseController?.abort();
            courseController = new AbortController();
            courseSearchError.textContent = '';

            const url = new URL(courseSearchUrl, window.location.origin);
            if (search.trim() !== '') {
                url.searchParams.set('search', search.trim());
            }

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseController.signal
                });

                if (!response.ok) {
                    throw new Error(`Course search failed with status ${response.status}`);
                }

                const courses = await response.json();
                if (!Array.isArray(courses)) {
                    throw new Error('Course search returned an invalid response');
                }

                courseResults.innerHTML = courses.length > 0
                    ? courses.map(buildCourseRow).join('')
                    : '<tr><td colspan="6" class="px-4 py-8 text-center text-gray-600">No courses found.</td></tr>';
                courseCount.textContent = String(courses.length);
                coursePagination.hidden = true;
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                courseSearchError.textContent = 'Unable to search courses. Please try again.';
            }
        }

        courseSearchInput.addEventListener('input', function () {
            clearTimeout(courseSearchTimeout);
            courseController?.abort();
            courseSearchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endpush
