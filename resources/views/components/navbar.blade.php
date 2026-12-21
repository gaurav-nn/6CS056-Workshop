<nav class="bg-gray-900 text-white">
    <div class="mx-auto flex max-w-5xl flex-col items-center gap-3 px-4 py-4 md:flex-row md:justify-between md:px-6">
        <a href="{{ url('/') }}" class="text-xl font-bold">Training Institute</a>

        <div class="flex flex-wrap items-center justify-center gap-2">
        @auth
            <a href="{{ route('courses.index') }}"
               class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('courses.*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>
            <a href="{{ route('students.index') }}"
               class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('students.*') ? 'bg-gray-700' : '' }}">
                Students
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 cursor-pointer">Log Out</button>
            </form>
        @endauth

        @guest
            <a href="{{ route('register') }}"
               class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('register') ? 'bg-gray-700' : '' }}">
                Register
            </a>
            <a href="{{ route('login') }}"
               class="block rounded-md px-3 py-2 text-sm font-medium hover:bg-gray-700 {{ request()->routeIs('login') ? 'bg-gray-700' : '' }}">
                Login
            </a>
        @endguest
        </div>
    </div>
</nav>