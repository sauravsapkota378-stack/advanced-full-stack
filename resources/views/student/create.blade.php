<x-layouts.app title="Create Student">
<div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Create Student</h1><p class="mt-2 text-slate-600">Add a student to the institute directory.</p></div>
<form action="{{ route('students.store') }}" method="POST" class="form-card">
@csrf
<x-students.form :student="new \App\Models\Student()" />
<div class="form-actions"><button type="submit" class="btn">Create Student</button><a href="{{ route('students.index') }}">Cancel</a></div>
</form>
</x-layouts.app>
