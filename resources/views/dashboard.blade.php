<x-layouts.app title="Dashboard">
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">Training Institute</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Dashboard</h1>
            <p class="mt-2 text-slate-600">Welcome back, {{ auth()->user()->name }}. Choose an area to manage.</p>
        </div>
    </div>

    <div class="mt-8 grid grid-cols-1 gap-5 md:grid-cols-2">
        <a href="{{ route('courses.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-blue-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-100 text-blue-700">📚</div>
                <span class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-blue-600">→</span>
            </div>
            <h2 class="mt-5 text-xl font-semibold text-slate-900">Courses</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">Create, search, update, and manage training courses.</p>
        </a>

        <a href="{{ route('students.index') }}" class="group rounded-2xl border border-slate-200 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-emerald-300 hover:shadow-md">
            <div class="flex items-center justify-between">
                <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-emerald-100 text-emerald-700">👥</div>
                <span class="text-slate-400 transition group-hover:translate-x-1 group-hover:text-emerald-600">→</span>
            </div>
            <h2 class="mt-5 text-xl font-semibold text-slate-900">Students</h2>
            <p class="mt-2 text-sm leading-6 text-slate-600">View and manage student records in the institute directory.</p>
        </a>
    </div>
</x-layouts.app>
