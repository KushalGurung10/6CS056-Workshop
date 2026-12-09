@extends('layouts.app')

@section('title', 'Students')

@section('content')

<h1>Students</h1>

<a href="{{ route('students.create') }}" class="btn">
    Create Student
</a>

<div class="form-group">

    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students...">

</div>

<table>

    <thead>

        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>

    </thead>

    <tbody id="student-table-body">

        <tr>
            <td colspan="5">Loading students...</td>
        </tr>

    </tbody>

</table>

<div id="student-pagination">

    <button type="button" id="student-previous" disabled>
        Previous
    </button>

    <span id="student-page">Page 1 of 1</span>

    <button type="button" id="student-next" disabled>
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
                    <td colspan="5">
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
                    <td colspan="5">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        data.students.forEach(student => {

            studentTableRows += `
                <tr>
                    <td>${student.id}</td>

                    <td>${student.name}</td>

                    <td>${student.email}</td>

                    <td>${student.phone ?? ''}</td>

                    <td>
                        <a href="/students/${student.id}">View</a>

                        <a href="/students/${student.id}/edit">Edit</a>

                        <form
                            action="/students/${student.id}"
                            method="POST"
                            class="inline-form"
                            onsubmit="return confirm('Are you sure you want to delete this student?')">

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