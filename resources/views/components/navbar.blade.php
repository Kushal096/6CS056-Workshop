<nav class="bg-gray-900 text-white">
    <div class="w-full max-w-6xl mx-auto px-4 py-3 md:px-6 flex flex-col gap-3 md:flex-row md:items-center md:justify-between">
        <a href="{{ auth()->check() ? route('courses.index') : route('login') }}" class="text-lg font-bold tracking-tight text-white hover:text-gray-200 transition-colors">
            Training Institute
        </a>

        <div class="flex flex-col gap-2 md:flex-row md:items-center md:gap-2">
            @guest
                <a
                    href="{{ route('login') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('login') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Login
                </a>
                <a
                    href="{{ route('register') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('register') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Register
                </a>
            @endguest

            @auth
                <a
                    href="{{ route('students.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('students.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Students
                </a>
                <a
                    href="{{ route('courses.index') }}"
                    class="px-3 py-2 rounded-md text-sm font-medium transition-colors {{ request()->routeIs('courses.*') ? 'bg-blue-600 text-white' : 'text-gray-300 hover:bg-gray-700 hover:text-white' }}"
                >
                    Courses
                </a>
                <form method="POST" action="{{ route('logout') }}" class="m-0">
                    @csrf
                    <button
                        type="submit"
                        class="w-full md:w-auto text-left px-3 py-2 rounded-md text-sm font-medium text-gray-300 hover:bg-gray-700 hover:text-white transition-colors cursor-pointer"
                    >
                        Logout
                    </button>
                </form>
            @endauth
        </div>
    </div>
</nav>
