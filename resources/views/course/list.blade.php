@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <p class="text-sm font-medium text-blue-600">Learning catalogue</p>
            <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Courses</h1>
            <p class="mt-2 text-slate-600">Browse and manage your training courses.</p>
        </div>
        <a href="{{ route('courses.create') }}" class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">Create Course</a>
    </div>

    <div class="mt-8">
        <label for="course-search" class="block text-sm font-medium text-slate-700">Search courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..." class="mt-2 w-full rounded-lg border border-slate-300 bg-white px-4 py-2.5 text-sm text-slate-900 shadow-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-200 sm:max-w-md">
    </div>

    <div id="course-results" class="mt-6 grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-3">
        @forelse($courses as $course)
            <x-course-card :course="$course" />
        @empty
            <p class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">No courses found.</p>
        @endforelse
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        function buildCourseCard(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            const statusClasses = course.is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600';
            const status = course.is_active ? 'Active' : 'Inactive';

            return `
                <article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-lg font-semibold text-slate-900">${escapeHtml(course.name)}</h2>
                        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold ${statusClasses}">${status}</span>
                    </div>
                    <p class="mt-3 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">${escapeHtml(course.description || 'No description provided.')}</p>
                    <dl class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 text-sm">
                        <div><dt class="text-slate-500">Duration</dt><dd class="mt-1 font-medium text-slate-800">${escapeHtml(course.duration)} weeks</dd></div>
                        <div><dt class="text-slate-500">Fee</dt><dd class="mt-1 font-medium text-slate-800">Rs. ${Number(course.fee).toFixed(2)}</dd></div>
                        <div><dt class="text-slate-500">Difficulty</dt><dd class="mt-1 font-medium capitalize text-slate-800">${escapeHtml(course.difficulty)}</dd></div>
                    </dl>
                    <div class="mt-5 flex flex-wrap items-center gap-2">
                        <a href="/courses/${course.id}" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white hover:bg-blue-700">View</a>
                        <a href="/courses/${course.id}/edit" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="rounded-lg border border-red-200 px-3 py-2 text-sm font-medium text-red-600 hover:bg-red-50">Delete</button>
                        </form>
                    </div>
                </article>
            `;
        }

        async function searchCourses(search) {
            if (courseController) courseController.abort();
            courseController = new AbortController();

            try {
                const params = new URLSearchParams({ search });
                const response = await fetch(`/courses/search?${params}`, { signal: courseController.signal });
                if (!response.ok) throw new Error(`Search failed with status ${response.status}`);
                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildCourseCard).join('')
                    : '<p class="col-span-full rounded-xl border border-dashed border-slate-300 bg-white px-6 py-10 text-center text-slate-500">No courses found.</p>';
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML = '<p class="col-span-full rounded-xl border border-dashed border-red-200 bg-red-50 px-6 py-10 text-center text-red-700">Unable to load courses. Please try again.</p>';
                console.error(error);
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });
    </script>
@endsection
