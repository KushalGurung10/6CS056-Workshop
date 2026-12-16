@extends('layouts.app')

@section('title', 'Register')

@section('content')

<!-- Centre the registration panel -->
<div class="min-h-[60vh] flex items-center justify-center py-8">

    <!-- Registration white panel -->
    <div class="w-full max-w-md bg-white border border-gray-200 rounded-xl shadow-sm p-5 sm:p-8">

        <!-- Heading -->
        <h2 class="text-2xl font-bold text-gray-800 text-center mb-2">
            Create Account
        </h2>

        <p class="text-gray-500 text-sm text-center mb-6">
            Register for a new Training Institute account.
        </p>

        <!-- Display validation errors -->
        @if ($errors->any())
        <div class="mb-4 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-red-700">

            @foreach ($errors->all() as $error)
            <p class="text-sm">{{ $error }}</p>
            @endforeach

        </div>
        @endif

        <!-- Registration form -->
        <form action="{{ route('register') }}" method="POST">

            @csrf

            <!-- Name -->
            <div class="mb-4">

                <label for="name" class="block mb-1 font-medium text-gray-700">
                    Name
                </label>

                <input
                    type="text"
                    id="name"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

            </div>

            <!-- Email -->
            <div class="mb-4">

                <label for="email" class="block mb-1 font-medium text-gray-700">
                    Email
                </label>

                <input
                    type="email"
                    id="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

            </div>

            <!-- Password -->
            <div class="mb-4">

                <label for="password" class="block mb-1 font-medium text-gray-700">
                    Password
                </label>

                <input
                    type="password"
                    id="password"
                    name="password"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

            </div>

            <!-- Confirm password -->
            <div class="mb-5">

                <label for="password_confirmation" class="block mb-1 font-medium text-gray-700">
                    Confirm Password
                </label>

                <input
                    type="password"
                    id="password_confirmation"
                    name="password_confirmation"
                    required
                    class="w-full rounded-lg border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200">

            </div>

            <!-- Submit button -->
            <button
                type="submit"
                class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 cursor-pointer font-medium">
                Register
            </button>

        </form>

        <!-- Login link -->
        <p class="text-center text-sm text-gray-600 mt-6">

            Already have an account?

            <a href="{{ route('login') }}"
                class="text-blue-600 font-medium hover:text-blue-800 hover:underline">
                Login
            </a>

        </p>

    </div>

</div>

@endsection