@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Students</h1>
            <p class="mt-1 text-sm text-gray-600">Browse student records and search by name, email, or phone.</p>
        </div>

        <a
            href="{{ route('students.create') }}"
            class="w-full sm:w-auto inline-flex items-center justify-center bg-blue-600 hover:bg-blue-700 text-white text-sm font-medium px-4 py-2 rounded-md transition-colors"
        >
            Create Student
        </a>
    </div>

    <div class="bg-white border border-gray-200 rounded-lg shadow-sm overflow-hidden">
        <div class="p-4 md:p-6 border-b border-gray-200">
            <label for="student-search" class="block text-sm font-medium text-gray-700 mb-1">Search Students</label>
            <input
                type="search"
                id="student-search"
                placeholder="Search students..."
                class="w-full md:max-w-sm bg-white border border-gray-300 rounded-md px-3 py-2 text-sm text-gray-900 focus:outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-500/20"
            >
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[600px] divide-y divide-gray-200 text-left text-sm">
                <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">ID</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Name</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Email</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Phone</th>
                        <th class="px-4 py-3 text-xs font-semibold uppercase tracking-wider text-gray-600 whitespace-nowrap">Actions</th>
                    </tr>
                </thead>

                <tbody id="student-table-body" class="divide-y divide-gray-200 bg-white">
                    {{-- Students load through Fetch --}}
                </tbody>
            </table>
        </div>

        <div class="px-4 py-3 md:px-6 border-t border-gray-200 bg-gray-50 flex items-center justify-between gap-4">
            <button
                type="button"
                id="student-previous"
                disabled
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 cursor-pointer transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white"
            >
                Previous
            </button>
            <span id="student-page" class="text-sm font-medium text-gray-600">Page 1</span>
            <button
                type="button"
                id="student-next"
                class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 cursor-pointer transition-colors disabled:opacity-50 disabled:cursor-not-allowed disabled:hover:bg-white"
            >
                Next
            </button>
        </div>
    </div>

    <script>
        const studentsDataUrl = "{{ route('students.data') }}";
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout = null;

        function escapeHtml(value) {
            const div = document.createElement('div');
            div.textContent = value == null ? '' : String(value);
            return div.innerHTML
                .replaceAll('"', '&quot;')
                .replaceAll("'", '&#39;');
        }

        function renderStudents(data) {
            const body = document.getElementById('student-table-body');
            const csrfMeta = document.querySelector('meta[name="csrf-token"]');
            const csrfToken = csrfMeta ? csrfMeta.content : '';

            if (!data.students.length) {
                body.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-gray-500">No students found.</td></tr>';
                return;
            }

            body.innerHTML = data.students.map(function (student) {
                return `
                    <tr class="hover:bg-gray-50 transition-colors">
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.id)}</td>
                        <td class="px-4 py-3 font-medium text-gray-900 whitespace-nowrap">${escapeHtml(student.name)}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.email)}</td>
                        <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <div class="flex items-center gap-2">
                                <a href="/students/${encodeURIComponent(student.id)}" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-gray-700 bg-white border border-gray-300 rounded-md hover:bg-gray-100 transition-colors">View</a>
                                <a href="/students/${encodeURIComponent(student.id)}/edit" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-blue-700 bg-blue-50 border border-blue-200 rounded-md hover:bg-blue-100 transition-colors">Edit</a>
                                <form action="/students/${encodeURIComponent(student.id)}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this student?')">
                                    <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                                    <input type="hidden" name="_method" value="DELETE">
                                    <button type="submit" class="inline-flex items-center px-2.5 py-1.5 text-xs font-medium text-white bg-red-600 rounded-md hover:bg-red-700 cursor-pointer transition-colors">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                `;
            }).join('');
        }

        function updateStudentPagination(current, last) {
            document.getElementById('student-previous').disabled = current <= 1;
            document.getElementById('student-next').disabled = current >= last;
            document.getElementById('student-page').textContent = 'Page ' + current;
        }

        async function loadStudents(page = 1) {
            const body = document.getElementById('student-table-body');
            const search = document.getElementById('student-search').value;

            if (studentController) {
                studentController.abort();
            }

            studentController = new AbortController();

            const params = new URLSearchParams({
                search: search,
                page: String(page),
            });
            const url = `${studentsDataUrl}?${params.toString()}`;

            try {
                const response = await fetch(url, {
                    signal: studentController.signal,
                    headers: {
                        'Accept': 'application/json',
                    },
                });

                if (!response.ok) {
                    throw new Error('Student data request failed');
                }

                const data = await response.json();

                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;

                renderStudents(data);
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                body.innerHTML = '<tr><td colspan="5" class="px-4 py-8 text-center text-red-600">Error loading students. Please try again.</td></tr>';
            }
        }

        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);

            document.getElementById('student-next').addEventListener('click', function () {
                if (currentStudentPage < lastStudentPage) {
                    loadStudents(currentStudentPage + 1);
                }
            });

            document.getElementById('student-previous').addEventListener('click', function () {
                if (currentStudentPage > 1) {
                    loadStudents(currentStudentPage - 1);
                }
            });

            document.getElementById('student-search').addEventListener('input', function () {
                clearTimeout(studentSearchTimeout);
                studentSearchTimeout = setTimeout(function () {
                    loadStudents(1);
                }, 300);
            });
        });
    </script>
@endsection
