@extends('layouts.app')

@section('title', 'Courses')

@section('content')

<h1>Courses</h1>

<a href="{{ route('courses.create') }}" class="btn">Create Course</a>

<div class="form-group">
    <label for="course-search">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name...">
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Duration</th>
            <th>Fee(Rs.)</th>
            <th>Difficulty</th>
            <th>Active</th>
            <th>Actions</th>
        </tr>
    </thead>

    <tbody id="course-results">
        <tr>
            <td colspan="7">Loading courses...</td>
        </tr>
    </tbody>
</table>

<div id="course-pagination">

    <button type="button" id="course-previous" disabled>
        Previous
    </button>

    <span id="course-page">Page 1 of 1</span>

    <button type="button" id="course-next" disabled>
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
                    <td colspan="7">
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
                    <td colspan="7">No courses found.</td>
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
            <tr>
                <td>${course.id}</td>

                <td>${course.name}</td>

                <td>${course.duration} weeks</td>

                <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                <td>${course.difficulty}</td>

                <td>${course.is_active ? 'Yes' : 'No'}</td>

                <td>
                    <a href="/courses/${course.id}">View</a>

                    <a href="/courses/${course.id}/edit">Edit</a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this course?')">

                        <input
                            type="hidden"
                            name="_token"
                            value="${csrfToken}">

                        <input
                            type="hidden"
                            name="_method"
                            value="DELETE">

                        <button type="submit" class="btn">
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