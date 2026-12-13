@extends('layouts.app', ['title' => 'Students'])

@section('content')
    <div class="mb-6 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h1 class="text-2xl font-semibold">Students</h1>
            <p class="mt-1 text-sm text-zinc-600">Search and browse student records</p>
        </div>
        <a href="{{ route('students.create') }}" class="inline-flex w-fit rounded-md bg-teal-700 px-4 py-2 text-sm font-semibold text-white hover:bg-teal-800">Add Student</a>
    </div>

    <div class="mb-5">
        <label for="student-search" class="block text-sm font-medium text-zinc-700">Search Students</label>
        <input id="student-search" type="search" placeholder="Search students..." class="mt-1 w-full max-w-md rounded-md border border-zinc-300 bg-white px-3 py-2 text-sm">
        <p id="student-load-error" class="mt-2 text-sm text-red-700" role="alert"></p>
    </div>

    <div class="overflow-hidden rounded-md border border-zinc-200 bg-white">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-zinc-200 text-sm">
                <thead class="bg-zinc-100 text-left text-xs font-semibold uppercase text-zinc-600">
                    <tr>
                        <th class="px-4 py-3">ID</th>
                        <th class="px-4 py-3">Name</th>
                        <th class="px-4 py-3">Email</th>
                        <th class="px-4 py-3">Phone</th>
                        <th class="px-4 py-3 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="student-table-body" class="divide-y divide-zinc-100">
                </tbody>
            </table>
        </div>
    </div>

    <div id="student-pagination" class="mt-6 flex items-center justify-center gap-4">
        <button type="button" id="student-previous" disabled class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
        <span id="student-page" class="text-sm text-zinc-700">Page 1</span>
        <button type="button" id="student-next" disabled class="rounded-md border border-zinc-300 px-4 py-2 text-sm font-medium disabled:cursor-not-allowed disabled:opacity-50">Next</button>
    </div>
@endsection

@push('scripts')
    <script>
        const studentSearchInput = document.querySelector('#student-search');
        const studentTableBody = document.querySelector('#student-table-body');
        const studentLoadError = document.querySelector('#student-load-error');
        const studentDataUrl = @json(route('students.data'));
        const studentShowUrl = @json(route('students.show', ['student' => '__STUDENT_ID__']));
        const studentEditUrl = @json(route('students.edit', ['student' => '__STUDENT_ID__']));
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) {
            return String(value ?? '').replace(/[&<>"']/g, character => ({
                '&': '&amp;',
                '<': '&lt;',
                '>': '&gt;',
                '"': '&quot;',
                "'": '&#039;'
            })[character]);
        }

        function studentUrl(template, id) {
            return template.replace('__STUDENT_ID__', encodeURIComponent(id));
        }

        function renderStudents(data) {
            if (data.students.length === 0) {
                return '<tr><td colspan="5" class="px-4 py-8 text-center text-zinc-600">No students found.</td></tr>';
            }

            return data.students.map(student => `
                <tr>
                    <td class="px-4 py-3">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium text-zinc-950">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-zinc-700">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 text-zinc-700">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3">
                        <div class="flex justify-end gap-2">
                            <a href="${studentUrl(studentShowUrl, student.id)}" class="rounded-md border border-zinc-300 px-3 py-1.5 font-medium hover:bg-zinc-100">View</a>
                            <a href="${studentUrl(studentEditUrl, student.id)}" class="rounded-md border border-zinc-300 px-3 py-1.5 font-medium hover:bg-zinc-100">Edit</a>
                        </div>
                    </td>
                </tr>
            `).join('');
        }

        function updateStudentPagination(currentPage, lastPage) {
            document.querySelector('#student-previous').disabled = currentPage === 1;
            document.querySelector('#student-next').disabled = currentPage === lastPage;
            document.querySelector('#student-page').textContent = `Page ${currentPage} of ${lastPage}`;
        }

        async function loadStudents(page = 1) {
            studentController?.abort();
            studentController = new AbortController();
            studentLoadError.textContent = '';

            const url = new URL(studentDataUrl, window.location.origin);
            const search = studentSearchInput.value.trim();
            if (search !== '') {
                url.searchParams.set('search', search);
            }
            url.searchParams.set('page', String(page));

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: studentController.signal
                });

                if (!response.ok) {
                    throw new Error(`Student request failed with status ${response.status}`);
                }

                const data = await response.json();
                if (!Array.isArray(data.students) || !Number.isInteger(data.current_page) || !Number.isInteger(data.last_page)) {
                    throw new Error('Student request returned an invalid response');
                }

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                studentTableBody.innerHTML = renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                studentLoadError.textContent = 'Unable to load students. Please try again.';
            }
        }

        document.addEventListener('DOMContentLoaded', () => loadStudents(1));

        document.querySelector('#student-next').addEventListener('click', () => {
            if (currentStudentPage < lastStudentPage) {
                loadStudents(currentStudentPage + 1);
            }
        });

        document.querySelector('#student-previous').addEventListener('click', () => {
            if (currentStudentPage > 1) {
                loadStudents(currentStudentPage - 1);
            }
        });

        studentSearchInput.addEventListener('input', () => {
            clearTimeout(studentSearchTimeout);
            studentController?.abort();
            studentSearchTimeout = setTimeout(() => loadStudents(1), 300);
        });
    </script>
@endpush
