@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')

<div class="w-full max-w-2xl mx-auto">

    <!-- White form panel -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-4 sm:p-6">

        <!-- Page heading -->
        <h1 class="text-2xl font-bold text-gray-800 mb-2">
            Edit Course
        </h1>

        <p class="text-sm text-gray-500 mb-6">
            Update the information of this course.
        </p>

        <!-- Course update form -->
        <form action="{{ route('courses.update', $course) }}" method="POST">

            @csrf

            @method('PUT')

            @include('course._form')

            <!-- Form buttons -->
            <div class="flex flex-col sm:flex-row gap-3 mt-6">

                <a href="{{ route('courses.show', $course) }}"
                    class="w-full sm:w-auto text-center bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                    Cancel
                </a>

                <button type="submit"
                    class="w-full sm:w-auto bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer">
                    Update Course
                </button>

            </div>

        </form>

    </div>

</div>

@endsection