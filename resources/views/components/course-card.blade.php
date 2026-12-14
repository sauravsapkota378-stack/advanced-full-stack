@props(['course'])

<article class="flex h-full flex-col rounded-xl border border-slate-200 bg-white p-5 shadow-sm transition hover:-translate-y-0.5 hover:shadow-md">
    <div class="flex items-start justify-between gap-3">
        <h2 class="text-lg font-semibold text-slate-900">{{ $course->name }}</h2>
        <span class="shrink-0 rounded-full px-2.5 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-600' }}">
            {{ $course->is_active ? 'Active' : 'Inactive' }}
        </span>
    </div>

    <p class="mt-3 line-clamp-3 flex-1 text-sm leading-6 text-slate-600">
        {{ $course->description ?: 'No description provided.' }}
    </p>

    <dl class="mt-5 grid grid-cols-2 gap-3 border-t border-slate-100 pt-4 text-sm">
        <div>
            <dt class="text-slate-500">Duration</dt>
            <dd class="mt-1 font-medium text-slate-800">{{ $course->duration }} weeks</dd>
        </div>
        <div>
            <dt class="text-slate-500">Fee</dt>
            <dd class="mt-1 font-medium text-slate-800">Rs. {{ number_format($course->fee, 2) }}</dd>
        </div>
        <div>
            <dt class="text-slate-500">Difficulty</dt>
            <dd class="mt-1 font-medium capitalize text-slate-800">{{ $course->difficulty }}</dd>
        </div>
    </dl>

    <div class="mt-5 flex flex-wrap items-center gap-2">
        <a href="{{ route('courses.show', $course) }}" class="rounded-lg bg-blue-600 px-3 py-2 text-sm font-medium text-white transition hover:bg-blue-700">View</a>
        <a href="{{ route('courses.edit', $course) }}" class="rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">Edit</a>
        <x-delete-form :action="route('courses.destroy', $course)" />
    </div>
</article>
