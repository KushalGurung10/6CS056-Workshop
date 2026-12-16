@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="w-full max-w-4xl mx-auto">

    <!-- Page heading -->
    <div class="mb-6">
        <h1 class="text-2xl font-bold text-gray-800">
            Student Details
        </h1>

        <p class="text-sm text-gray-500 mt-1">
            View information about this student.
        </p>
    </div>

    <!-- White detail card -->
    <div class="bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

        <!-- Student information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- ID -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Student ID</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $student->id }}
                </p>
            </div>

            <!-- Name -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Full Name</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $student->name }}
                </p>
            </div>

            <!-- Email -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Email Address</p>
                <p class="text-lg font-semibold text-gray-900 break-words">
                    {{ $student->email }}
                </p>
            </div>

            <!-- Phone -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Phone Number</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $student->phone ?: 'Not available' }}
                </p>
            </div>

            <!-- Date of birth -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Date of Birth</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') ?? 'Not available' }}
                </p>
            </div>

            <!-- Age -->
            <div>
                <p class="text-sm text-gray-500 mb-1">Age</p>
                <p class="text-lg font-semibold text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </p>
            </div>

            <!-- Address -->
            <div class="md:col-span-2">
                <p class="text-sm text-gray-500 mb-1">Address</p>

                <p class="text-gray-900 leading-relaxed">
                    {{ $student->address ?: 'Not available' }}
                </p>
            </div>

        </div>

        <!-- Action buttons -->
        <div class="flex flex-col sm:flex-row gap-3 mt-8 pt-6 border-t border-gray-200">

            <a href="{{ route('students.index') }}"
                class="text-center bg-gray-200 text-gray-800 px-4 py-2 rounded-lg hover:bg-gray-300">
                Back to Students
            </a>

            <a href="{{ route('students.edit', $student) }}"
                class="text-center bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700">
                Edit Student
            </a>

        </div>

    </div>

</div>

@endsection