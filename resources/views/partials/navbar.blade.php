<nav class="bg-gray-900 text-white px-4 py-4">

    <div class="flex flex-col md:flex-row items-center justify-between gap-4">

        <p class="text-xl font-bold hover:text-blue-300 cursor-pointer transition-colors duration-200 select-none">
            Training Institute
        </p>

        <div class="flex flex-col md:flex-row items-center gap-3">

            @guest

            <a href="{{ route('register') }}"
                class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : '' }}">
                Register
            </a>

            <a href="{{ route('login') }}"
                class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : '' }}">
                Login
            </a>

            @endguest

            @auth

            <a href="{{ route('students.index') }}"
                class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : '' }}">
                Students
            </a>

            <a href="{{ route('courses.index') }}"
                class="px-4 py-2 rounded hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : '' }}">
                Courses
            </a>


            <form
                action="{{ route('logout') }}"
                method="POST"
                data-confirm="true"
                data-confirm-title="Log Out?"
                data-confirm-message="Are you sure you want to log out of your account?"
                data-confirm-action="Yes, Log Out"
                data-confirm-variant="danger">

                @csrf

                <button
                    type="submit"
                    class="px-4 py-2 rounded hover:bg-red-700 bg-red-600 text-white cursor-pointer">

                    Log Out

                </button>

            </form>


            @endauth

        </div>

    </div>

</nav>