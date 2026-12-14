<nav class="w-full shrink-0 bg-slate-900 px-4 py-5 text-slate-100 md:w-64 md:min-h-screen md:px-5">
    <div class="flex items-center justify-between md:block">
        <a href="{{ url('/') }}" class="text-xl font-bold tracking-tight text-white">Training Institute</a>
    </div>

    <div class="mt-6 space-y-1">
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
            <div class="mt-6 border-t border-slate-700 pt-4">
                <p class="px-3 text-xs text-slate-400">Signed in as</p>
                <p class="truncate px-3 py-1 text-sm font-medium text-slate-200">{{ auth()->user()->name }}</p>
            <form action="{{ route('logout') }}" method="POST" class="mt-2 px-3">
                @csrf
                <button type="submit" class="w-full rounded-lg border border-slate-700 px-3 py-2 text-left text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Log Out</button>
            </form>
            </div>
        @else
            <a href="{{ route('register') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Register</a>
            <a href="{{ route('login') }}" class="block rounded-lg px-3 py-2 text-sm font-medium text-slate-300 transition hover:bg-slate-800 hover:text-white">Login</a>
        @endauth
    </div>
</nav>
