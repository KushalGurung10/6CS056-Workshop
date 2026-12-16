@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<!-- Page heading and Create Course button -->
<div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between mb-6">

    <div>
        <h1 class="text-3xl font-bold text-gray-800">
            Courses
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            View, search and manage all available courses.
        </p>
    </div>

    <a href="{{ route('courses.create') }}"
        class="inline-block text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer">
        Create Course
    </a>

</div>


<!-- White listing panel -->
<div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

    <!-- Course search -->
    <div class="my-4">

        <label for="course-search" class="block mb-1 font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-gray-300 px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

    </div>


    <!-- Responsive table container -->
    <div class="overflow-x-auto">

        <table class="w-full min-w-[750px] border-collapse border border-gray-200">

            <thead class="bg-gray-100 text-gray-700">

                <tr>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        ID
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Name
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Duration
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Fee (Rs.)
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Difficulty
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Active
                    </th>

                    <th class="border-b border-gray-200 px-4 py-3 text-left text-sm font-semibold whitespace-nowrap">
                        Actions
                    </th>

                </tr>

            </thead>


            <tbody id="course-results" class="bg-white">

                <tr>
                    <td colspan="7" class="border-b border-gray-200 px-4 py-3 text-center">
                        Loading courses...
                    </td>
                </tr>

            </tbody>

        </table>

    </div>


    <!-- Course pagination -->
    <div id="course-pagination"
        class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mt-5">

        <button
            type="button"
            id="course-previous"
            disabled
            class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
            Previous
        </button>

        <span id="course-page" class="text-sm text-gray-600">
            Page 1 of 1
        </span>

        <button
            type="button"
            id="course-next"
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

    const searchInput =
        document.querySelector('#course-search');

    const courseResults =
        document.querySelector('#course-results');

    const previousButton =
        document.querySelector('#course-previous');

    const nextButton =
        document.querySelector('#course-next');

    const pageLabel =
        document.querySelector('#course-page');


    // ==========================================
    // 2. STORE PAGINATION INFORMATION
    // ==========================================

    let currentCoursePage = 1;
    let lastCoursePage = 1;

    let courseController = null;
    let searchTimeout;


    // Key used to remember course list state
    const courseStorageKey = 'courses-list-state';


    // ==========================================
    // 3. SAVE CURRENT PAGE INFORMATION
    // ==========================================

    function saveCourseListState() {

        sessionStorage.setItem(courseStorageKey, JSON.stringify({

            // Remember the current page number
            page: currentCoursePage,

            // Remember the search text
            search: searchInput.value,

            // Remember the scroll position
            scrollY: window.scrollY

        }));

    }


    // ==========================================
    // 4. LOAD COURSES FROM LARAVEL
    // ==========================================

    async function loadCourses(page = 1, restoreState = null) {

        try {

            // Cancel previous request
            if (courseController) {
                courseController.abort();
            }

            // Create a new AbortController
            courseController = new AbortController();


            // Get search value and page number
            const params = new URLSearchParams({

                search: searchInput.value,

                page: page

            });


            // Send request to Laravel
            const response = await fetch(`/courses/search?${params}`, {

                signal: courseController.signal

            });


            if (!response.ok) {
                throw new Error('Unable to load courses.');
            }


            // Convert response into JSON
            const data = await response.json();


            // Make sure at least one page is available
            const availablePages = Math.max(1, Number(data.last_page) || 1);


            // If the saved page no longer exists,
            // load the last available page instead
            if (page > availablePages) {

                return await loadCourses(availablePages, restoreState);

            }


            // Update pagination information
            currentCoursePage = data.current_page;
            lastCoursePage = availablePages;


            // Display courses
            renderCourses(data.courses);


            // Update pagination buttons
            updateCoursePagination();


            // Restore previous scroll position
            if (restoreState) {

                sessionStorage.removeItem(courseStorageKey);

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

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="border-b border-gray-200 px-4 py-3 text-center">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;

        }

    }


    // ==========================================
    // 5. DISPLAY COURSE ROWS
    // ==========================================

    function renderCourses(courses) {

        courseResults.innerHTML = '';


        // Check whether courses exist
        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="border-b border-gray-200 px-4 py-3 text-center">
                        No courses found.
                    </td>
                </tr>
            `;

            return;
        }


        // Loop through each course
        courses.forEach(course => {

            courseResults.innerHTML += buildTableRow(course);

        });

    }


    // ==========================================
    // 6. BUILD ONE COURSE TABLE ROW
    // ==========================================

    function buildTableRow(course) {

        // Get CSRF token from the layout
        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');


        return `

            <tr class="hover:bg-gray-50">

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    ${course.id}
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    ${course.name}
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    ${course.duration} weeks
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    Rs. ${Number(course.fee).toFixed(2)}
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    ${course.difficulty}
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">
                    ${course.is_active ? 'Yes' : 'No'}
                </td>

                <td class="border-b border-gray-200 px-4 py-3 whitespace-nowrap">

                    <a
                        href="/courses/${course.id}"
                        class="text-blue-600 hover:text-blue-800">
                        View
                    </a>

                    <a
                        href="/courses/${course.id}/edit"
                        class="text-green-600 hover:text-green-800 ml-2">
                        Edit
                    </a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        class="inline"
                        data-confirm="true"
                        data-confirm-title="Delete Course?"
                        data-confirm-message="Are you sure you want to delete this course? This action cannot be undone."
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

    }


    // ==========================================
    // 7. UPDATE PAGINATION BUTTONS
    // ==========================================

    function updateCoursePagination() {

        pageLabel.textContent =
            `Page ${currentCoursePage} of ${lastCoursePage}`;

        previousButton.disabled =
            currentCoursePage <= 1;

        nextButton.disabled =
            currentCoursePage >= lastCoursePage;

    }


    // ==========================================
    // 8. PREVIOUS BUTTON
    // ==========================================

    previousButton.addEventListener('click', function() {

        if (currentCoursePage > 1) {

            loadCourses(currentCoursePage - 1);

        }

    });


    // ==========================================
    // 9. NEXT BUTTON
    // ==========================================

    nextButton.addEventListener('click', function() {

        if (currentCoursePage < lastCoursePage) {

            loadCourses(currentCoursePage + 1);

        }

    });


    // ==========================================
    // 10. SEARCH COURSES
    // ==========================================

    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {

            // New search always starts from page 1
            loadCourses(1);

        }, 300);

    });


    // ==========================================
    // 11. SAVE STATE BEFORE OPENING EDIT PAGE
    // ==========================================

    document.addEventListener('click', function(event) {

        const link = event.target.closest('a[href]');

        if (!link) return;

        const url = new URL(link.href, window.location.origin);

        if (/^\/courses\/\d+\/edit\/?$/.test(url.pathname)) {

            saveCourseListState();

        }

    });


    // ==========================================
    // 12. SAVE STATE BEFORE CONFIRMED DELETION
    // ==========================================

    document.addEventListener('submit', function(event) {

        const form = event.target;

        if (!(form instanceof HTMLFormElement)) return;


        const method = form.querySelector('input[name="_method"]');

        if (!method || method.value.toUpperCase() !== 'DELETE') {
            return;
        }


        // Save only after the user confirms the modal
        if (
            form.hasAttribute('data-confirm') &&
            form.dataset.confirmed !== 'true'
        ) {
            return;
        }


        const url = new URL(form.action, window.location.origin);

        if (/^\/courses\/\d+\/?$/.test(url.pathname)) {

            saveCourseListState();

        }

    });


    // ==========================================
    // 13. RESTORE PREVIOUS PAGE AND SEARCH
    // ==========================================

    document.addEventListener('DOMContentLoaded', function() {

        let savedState = null;

        const saved = sessionStorage.getItem(courseStorageKey);


        // Read previously saved information
        if (saved) {

            try {

                savedState = JSON.parse(saved);

                // Restore previous search text
                searchInput.value = savedState.search || '';

            } catch (error) {

                sessionStorage.removeItem(courseStorageKey);

            }

        }


        // Restore previous page or start from page 1
        if (savedState) {

            loadCourses(
                Math.max(1, Number(savedState.page) || 1),
                savedState
            );

        } else {

            loadCourses(1);

        }

    });
</script>

@endsection