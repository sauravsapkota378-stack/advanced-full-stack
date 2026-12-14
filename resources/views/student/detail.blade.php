<x-layouts.app title="Student Details">
<div class="mb-6"><p class="text-sm font-medium text-blue-600">Student directory</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Student Details</h1></div>
<div class="form-card">
    <dl class="divide-y divide-slate-100">
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">ID</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->id }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Name</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->name }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Email</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->email }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Phone</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->phone }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Address</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->address }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Date of Birth</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->date_of_birth?->format('d M Y') }}</dd></div>
        <div class="grid gap-1 py-3 sm:grid-cols-3"><dt class="font-medium text-slate-500">Age</dt><dd class="sm:col-span-2 text-slate-900">{{ $student->age ?? 'Not available' }}</dd></div>
    </dl>
    <div class="form-actions mt-4"><a href="{{ route('students.edit', $student) }}" class="btn">Edit Student</a><a href="{{ route('students.index') }}">Back to Students</a></div>
</div>
</x-layouts.app>
