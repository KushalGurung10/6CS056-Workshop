@extends('layouts.app')

@section('title', 'Students')

@section('content')

<!-- Page heading and Create Student button -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Students
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            View, search and manage registered students.
        </p>
    </div>

    <a href="{{ route('students.create') }}"
        class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer">
        Create Student
    </a>

</div>


<!-- White listing panel -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

    <!-- Student search -->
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


    <!-- Responsive table container -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[600px] border-collapse border border-gray-200">

            <thead class="bg-gray-100 text-gray-700">

                <tr>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        ID
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Name
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Email
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Phone
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Actions
                    </th>

                </tr>

            </thead>

            <tbody id="student-table-body" class="bg-white">

                <tr>
                    <td colspan="5" class="border-b border-gray-200 px-4 py-3 text-center">
                        Loading students...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- Student pagination -->
    <div id="student-pagination"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5">

        <button
            type="button"
            id="student-previous"
            disabled
            class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="student-page" class="text-sm text-gray-600">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="student-next"
            disabled
            class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
            Next
        </button>

    </div>

</div>


<script>
    // ==========================================
    // 1. GET HTML ELEMENTS
    // ==========================================

    const studentSearchInput =
        document.querySelector('#student-search');

    const studentTableBody =
        document.querySelector('#student-table-body');

    const studentPreviousButton =
        document.querySelector('#student-previous');

    const studentNextButton =
        document.querySelector('#student-next');

    const studentPageLabel =
        document.querySelector('#student-page');


    // ==========================================
    // 2. STORE PAGINATION INFORMATION
    // ==========================================

    let currentStudentPage = 1;
    let lastStudentPage = 1;

    let studentController = null;
    let studentSearchTimeout;


    // Key used to remember the student's list state
    const studentStorageKey = 'students-list-state';


    // ==========================================
    // 3. SAVE CURRENT PAGE INFORMATION
    // ==========================================

    function saveStudentListState() {

        sessionStorage.setItem(studentStorageKey, JSON.stringify({

            // Remember the current page number
            page: currentStudentPage,

            // Remember the search text
            search: studentSearchInput.value,

            // Remember the scroll position
            scrollY: window.scrollY

        }));

    }


    // ==========================================
    // 4. LOAD STUDENTS FROM LARAVEL
    // ==========================================

    async function loadStudents(page = 1, restoreState = null) {

        try {

            const search = studentSearchInput.value;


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


            // Send request to Laravel
            const response = await fetch(`/students/data?${params}`, {
                signal: studentController.signal
            });


            if (!response.ok) {
                throw new Error('Unable to load students.');
            }


            // Convert response into JSON
            const data = await response.json();


            // Make sure at least one page is available
            const availablePages = Math.max(1, Number(data.last_page) || 1);


            // If the saved page no longer exists,
            // load the last available page instead
            if (page > availablePages) {

                return await loadStudents(availablePages, restoreState);

            }


            // Update pagination information
            currentStudentPage = data.current_page;
            lastStudentPage = availablePages;


            // Display students
            studentTableBody.innerHTML = renderStudents(data);


            // Update pagination buttons
            updateStudentPagination();


            // Restore previous scroll position after editing or deleting
            if (restoreState) {

                sessionStorage.removeItem(studentStorageKey);

                requestAnimationFrame(() => {

                    window.scrollTo({
                        top: Number(restoreState.scrollY) || 0,
                        behavior: 'instant'
                    });

                });

            }


        } catch (error) {

            // Ignore cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="border-b border-gray-200 px-4 py-3 text-center">
                        Unable to load students. Please try again.
                    </td>
                </tr>
            `;
        }
    }


    // ==========================================
    // 5. DISPLAY STUDENT ROWS
    // ==========================================

    function renderStudents(data) {

        let studentTableRows = '';


        // Check whether students exist
        if (data.students.length === 0) {

            return `
                <tr>
                    <td colspan="5" class="border-b border-gray-200 px-4 py-3 text-center">
                        No students found.
                    </td>
                </tr>
            `;
        }


        // Get CSRF token
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');


        // Loop through students
        data.students.forEach(student => {

            studentTableRows += `

                <tr class="hover:bg-gray-50">

                    <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                        ${student.id}
                    </td>

                    <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                        ${student.name}
                    </td>

                    <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                        ${student.email}
                    </td>

                    <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                        ${student.phone ?? ''}
                    </td>

                    <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">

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
                            data-confirm="true"
                            data-confirm-title="Delete Student?"
                            data-confirm-message="Are you sure you want to delete this student? This action cannot be undone."
                            data-confirm-action="Yes, Delete"
                            data-confirm-variant="danger">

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


    // ==========================================
    // 6. UPDATE PAGINATION BUTTONS
    // ==========================================

    function updateStudentPagination() {

        studentPageLabel.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

        studentPreviousButton.disabled =
            currentStudentPage <= 1;

        studentNextButton.disabled =
            currentStudentPage >= lastStudentPage;

    }


    // ==========================================
    // 7. PREVIOUS BUTTON
    // ==========================================

    studentPreviousButton.addEventListener('click', function() {

        if (currentStudentPage > 1) {

            loadStudents(currentStudentPage - 1);

        }

    });


    // ==========================================
    // 8. NEXT BUTTON
    // ==========================================

    studentNextButton.addEventListener('click', function() {

        if (currentStudentPage < lastStudentPage) {

            loadStudents(currentStudentPage + 1);

        }

    });


    // ==========================================
    // 9. SEARCH STUDENTS
    // ==========================================

    studentSearchInput.addEventListener('input', function() {

        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {

            // New search always starts from page 1
            loadStudents(1);

        }, 300);

    });


    // ==========================================
    // 10. SAVE STATE BEFORE OPENING EDIT PAGE
    // ==========================================

    document.addEventListener('click', function(event) {

        const link = event.target.closest('a[href]');

        if (!link) return;

        const url = new URL(link.href, window.location.origin);

        if (/^\/students\/\d+\/edit\/?$/.test(url.pathname)) {

            saveStudentListState();

        }

    });


    // ==========================================
    // 11. SAVE STATE BEFORE CONFIRMED DELETION
    // ==========================================

    document.addEventListener('submit', function(event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;


        const method = form.querySelector('input[name="_method"]');

        if (!method || method.value.toUpperCase() !== 'DELETE') {
            return;
        }


        // Wait until the user confirms the delete modal
        if (
            form.hasAttribute('data-confirm') &&
            form.dataset.confirmed !== 'true'
        ) {
            return;
        }


        const url = new URL(form.action, window.location.origin);

        if (/^\/students\/\d+\/?$/.test(url.pathname)) {

            saveStudentListState();

        }

    });


    // ==========================================
    // 12. RESTORE PREVIOUS PAGE AND SEARCH
    // ==========================================

    document.addEventListener('DOMContentLoaded', function() {

        let savedState = null;

        const saved = sessionStorage.getItem(studentStorageKey);


        // Read previously saved information
        if (saved) {

            try {

                savedState = JSON.parse(saved);

                // Restore previous search text
                studentSearchInput.value = savedState.search || '';

            } catch (error) {

                sessionStorage.removeItem(studentStorageKey);

            }

        }


        // Restore previous page or start from page 1
        if (savedState) {

            loadStudents(
                Math.max(1, Number(savedState.page) || 1),
                savedState
            );

        } else {

            loadStudents(1);

        }

    });
</script>

@endsection