<x-layouts.app title="Create Student">
<div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Create Student</h1><p class="mt-2 text-slate-600">Add a student to the institute directory.</p></div>
<form action="{{ route('students.store') }}" method="POST" class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
@csrf
<x-students.form :student="new \App\Models\Student()" />
<div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5"><button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Student</button><a class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('students.index') }}">Cancel</a></div>
</form>
</x-layouts.app>
