<nav class="w-full shrink-0 bg-gray-900 px-4 py-4 text-white sm:px-6">
    <div class="mx-auto flex max-w-7xl flex-col gap-4 md:flex-row md:items-center md:justify-between">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>
        <div class="flex min-w-0 flex-col gap-1 md:flex-row md:items-center md:gap-2">
            @auth
            <a href="{{ route('dashboard') }}"
               class="block rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-slate-800 {{ request()->routeIs('dashboard') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">
                Dashboard
            </a>
            <a href="{{ route('students.index') }}"
               class="block rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-slate-800 {{ request()->routeIs('students.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">
                Students
            </a>
            <a href="{{ route('courses.index') }}"
               class="block rounded-lg px-3 py-2 text-sm font-medium transition hover:bg-slate-800 {{ request()->routeIs('courses.*') ? 'bg-slate-800 text-white' : 'text-slate-300' }}">
                Courses
            </a>
            <div class="flex flex-col gap-1 border-t border-gray-700 pt-2 md:flex-row md:items-center md:border-l md:border-t-0 md:pl-3 md:pt-0">
                <p class="hidden px-3 text-xs text-gray-400 lg:block">{{ auth()->user()->name }}</p>
            <form action="{{ route('logout') }}" method="POST" class="px-1">
                @csrf
                <button type="submit" class="w-full rounded-lg border border-slate-700 px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Log Out</button>
            </form>
            </div>
            @else
            <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Register</a>
            <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Login</a>
            @endauth
        </div>
    </div>
</nav>
