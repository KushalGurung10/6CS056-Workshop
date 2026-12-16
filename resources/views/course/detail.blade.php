@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<div class="w-full max-w-4xl mx-auto">

    <!-- Page heading -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Course Details
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            View information about this course.
        </p>
    </div>

    <!-- White detail card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

        <!-- Course information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- ID -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Course ID</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $course->id }}
                </p>
            </div>

            <!-- Name -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Course Name</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $course->name }}
                </p>
            </div>

            <!-- Duration -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Duration</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $course->duration }} weeks
                </p>
            </div>

            <!-- Fee -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Course Fee</p>
                <p class="text-lg font-semibold text-gray-900">
                    Rs. {{ number_format($course->fee, 2) }}
                </p>
            </div>

            <!-- Difficulty -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Difficulty</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $course->difficulty }}
                </p>
            </div>

            <!-- Active status -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Status</p>

                @if ($course->is_active)
                <span class="inline-block bg-green-100 text-green-700 px-3 py-1 rounded-full text-sm font-medium">
                    Active
                </span>
                @else
                <span class="inline-block bg-red-100 text-red-700 px-3 py-1 rounded-full text-sm font-medium">
                    Inactive
                </span>
                @endif
            </div>

            <!-- Description -->
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-1">Description</p>

                <p class="text-gray-900 leading-relaxed">
                    {{ $course->description ?: 'No description provided.' }}
                </p>
            </div>

        </div>

        <!-- Action buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('courses.index') }}"
                class="text-center bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                Back to Courses
            </a>

            <a href="{{ route('courses.edit', $course) }}"
                class="text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Edit Course
            </a>

        </div>

    </div>

</div>

@endsection