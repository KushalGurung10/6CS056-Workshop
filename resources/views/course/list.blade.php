@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1 class="text-3xl font-bold text-gray-800 mb-6">Courses</h1>

<a href="{{ route('courses.create') }}"
    class="inline-block bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer">
    Create Course
</a>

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

<div class="overflow-x-auto">

    <table class="w-full border-collapse border border-gray-300">

        <thead class="bg-gray-800 text-white">

            <tr>
                <th class="border border-gray-300 px-4 py-3 text-left">ID</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Name</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Duration</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Fee (Rs.)</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Difficulty</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Active</th>
                <th class="border border-gray-300 px-4 py-3 text-left">Actions</th>
            </tr>

        </thead>

        <tbody id="course-results" class="bg-white">

            <tr>
                <td colspan="7" class="border border-gray-300 px-4 py-3 text-center">
                    Loading courses...
                </td>
            </tr>

        </tbody>

    </table>

</div>

<div id="course-pagination" class="flex items-center gap-4 mt-4">

    <button
        type="button"
        id="course-previous"
        disabled
        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
        Previous
    </button>

    <span id="course-page">Page 1 of 1</span>

    <button
        type="button"
        id="course-next"
        disabled
        class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 disabled:opacity-50 disabled:cursor-not-allowed">
        Next
    </button>

</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    const previousButton = document.querySelector('#course-previous');
    const nextButton = document.querySelector('#course-next');
    const pageLabel = document.querySelector('#course-page');

    let currentCoursePage = 1;
    let lastCoursePage = 1;

    let courseController = null;
    let searchTimeout;

    // Load courses from the server
    async function loadCourses(page = 1) {

        try {

            // Cancel the previous request
            if (courseController) {
                courseController.abort();
            }

            courseController = new AbortController();

            // Get search value and page number
            const params = new URLSearchParams({
                search: searchInput.value,
                page: page
            });

            // Send Fetch request
            const response = await fetch(`/courses/search?${params}`, {
                signal: courseController.signal
            });

            if (!response.ok) {
                throw new Error('Unable to load courses');
            }

            // Convert response to JSON
            const data = await response.json();

            // Update page information
            currentCoursePage = data.current_page;
            lastCoursePage = data.last_page;

            // Display courses
            renderCourses(data.courses);

            // Update pagination buttons
            updateCoursePagination();

        } catch (error) {

            // Ignore cancelled requests
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="border border-gray-300 px-4 py-3 text-center">
                        Unable to load courses. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    // Display course rows
    function renderCourses(courses) {

        courseResults.innerHTML = '';

        if (courses.length === 0) {

            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="border border-gray-300 px-4 py-3 text-center">
                        No courses found.
                    </td>
                </tr>
            `;

            return;
        }

        courses.forEach(course => {

            courseResults.innerHTML += buildTableRow(course);

        });
    }

    // Build each course table row
    function buildTableRow(course) {

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        return `
            <tr class="hover:bg-gray-50">

                <td class="border border-gray-300 px-4 py-3">${course.id}</td>

                <td class="border border-gray-300 px-4 py-3">${course.name}</td>

                <td class="border border-gray-300 px-4 py-3">${course.duration} weeks</td>

                <td class="border border-gray-300 px-4 py-3">Rs. ${Number(course.fee).toFixed(2)}</td>

                <td class="border border-gray-300 px-4 py-3">${course.difficulty}</td>

                <td class="border border-gray-300 px-4 py-3">${course.is_active ? 'Yes' : 'No'}</td>

                <td class="border border-gray-300 px-4 py-3">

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
                        onsubmit="return confirm('Are you sure you want to delete this course?')">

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

    // Update Previous and Next buttons
    function updateCoursePagination() {

        pageLabel.textContent =
            `Page ${currentCoursePage} of ${lastCoursePage}`;

        previousButton.disabled = currentCoursePage <= 1;

        nextButton.disabled = currentCoursePage >= lastCoursePage;
    }

    // Previous button
    previousButton.addEventListener('click', function() {

        if (currentCoursePage > 1) {

            loadCourses(currentCoursePage - 1);

        }

    });

    // Next button
    nextButton.addEventListener('click', function() {

        if (currentCoursePage < lastCoursePage) {

            loadCourses(currentCoursePage + 1);

        }

    });

    // Debounced search
    searchInput.addEventListener('input', function() {

        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {

            loadCourses(1);

        }, 300);

    });

    // Load first page when the page opens
    document.addEventListener('DOMContentLoaded', function() {

        loadCourses(1);

    });
</script>

@endsection