@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">Students</h1>

<a href="{{ route('students.create') }}"
    class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer">
    Create Student
</a>

<div class="my-4">

    <label for="student-search" class="block mb-1 font-medium text-gray-700">
        Search Students
    </label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
        class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

</div>

<div class="overflow-x-auto">

    <table class="w-full border-collapse border border-gray-300">

        <thead class="bg-gray-800 text-white">

            <tr>
                <th class="border border-gray-300 px-4 py-3 text-left">ID</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Name</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Email</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Phone</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Actions</th>
            </tr>

        </thead>

        <tbody id="student-table-body" class="bg-white">

            <tr>
                <td colspan="5" class="border border-gray-300 px-4 py-3 text-center">
                    Loading students...
                </td>
            </tr>

        </tbody>

    </table>

</div>

<div id="student-pagination" class="flex items-center gap-4 mt-4">

    <button
        type="button"
        id="student-previous"
        disabled
        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
        Previous
    </button>

    <span id="student-page">Page 1 of 1</span>

    <button
        type="button"
        id="student-next"
        disabled
        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
        Next
    </button>

</div>

<script>
    let currentStudentPage = 1;

    let lastStudentPage = 1;

    let studentController = null;

    // Load students from the server
    async function loadStudents(page = 1) {

        try {

            // Get the current search value
            const search = document.querySelector('#student-search').value;

            // Build URL parameters
            const params = new URLSearchParams({
                search: search,
                page: page
            });

            // Cancel previous request
            if (studentController) {
                studentController.abort();
            }

            // Create a new AbortController
            studentController = new AbortController();

            // Send Fetch request
            const response = await fetch(`/students/data?${params}`, {
                signal: studentController.signal
            });

            // Check response
            if (!response.ok) {
                throw new Error('Unable to load students.');
            }

            // Convert response to JSON
            const data = await response.json();

            // Update pagination state
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            // Display students
            document.querySelector('#student-table-body').innerHTML =
                renderStudents(data);

            // Update pagination controls
            updateStudentPagination();

        } catch (error) {

            // Ignore cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            document.querySelector('#student-table-body').innerHTML = `
                <tr>
                    <td colspan="5" class="border border-gray-300 px-4 py-3 text-center">
                        Unable to load students. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    // Display student rows
    function renderStudents(data) {

        let studentTableRows = '';

        if (data.students.length === 0) {

            return `
                <tr>
                    <td colspan="5" class="border border-gray-300 px-4 py-3 text-center">
                        No students found.
                    </td>
                </tr>
            `;
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        data.students.forEach(student => {

            studentTableRows += `
                <tr class="hover:bg-gray-50">

                    <td class="border border-gray-300 px-4 py-3">${student.id}</td>

                    <td class="border border-gray-300 px-4 py-3">${student.name}</td>

                    <td class="border border-gray-300 px-4 py-3">${student.email}</td>

                    <td class="border border-gray-300 px-4 py-3">${student.phone ?? ''}</td>

                    <td class="border border-gray-300 px-4 py-3">

                        <a
                            href="/students/${student.id}"
                            class="text-blue-600 hover:text-blue-800">
                            View
                        </a>

                        <a
                            href="/students/${student.id}/edit"
                            class="text-green-600 hover:text-green-800 ml-2">
                            Edit
                        </a>

                        <form
                            action="/students/${student.id}"
                            method="POST"
                            class="inline"
                            onsubmit="return confirm('Are you sure you want to delete this student?')">

                            <input
                                type="hidden"
                                name="_token"
                                value="${csrfToken}">

                            <input
                                type="hidden"
                                name="_method"
                                value="DELETE">

                            <button
                                type="submit"
                                class="bg-red-600 text-white px-3 py-1 rounded-lg hover:bg-red-700 cursor-pointer ml-2">
                                Delete
                            </button>

                        </form>

                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    // Update pagination controls
    function updateStudentPagination() {

        const previousButton =
            document.querySelector('#student-previous');

        const nextButton =
            document.querySelector('#student-next');

        const pageLabel =
            document.querySelector('#student-page');

        // Display current page and last page
        pageLabel.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

        // Disable Previous on first page
        previousButton.disabled = currentStudentPage <= 1;

        // Disable Next on last page
        nextButton.disabled = currentStudentPage >= lastStudentPage;
    }

    // Load first page when page opens
    document.addEventListener('DOMContentLoaded', function() {

        loadStudents(1);

    });

    // Next button
    document.querySelector('#student-next').addEventListener('click', function() {

        if (currentStudentPage < lastStudentPage) {

            loadStudents(currentStudentPage + 1);

        }

    });

    // Previous button
    document.querySelector('#student-previous').addEventListener('click', function() {

        if (currentStudentPage > 1) {

            loadStudents(currentStudentPage - 1);

        }

    });

    // Debounced search
    let studentSearchTimeout;

    document.querySelector('#student-search').addEventListener('input', function() {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {

            // Start searching from page 1
            loadStudents(1);

        }, 300);

    });
</script>

@endsection