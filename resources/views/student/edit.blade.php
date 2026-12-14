<x-layouts.app title="Edit Student">
    <div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Edit Student</h1><p class="mt-2 text-slate-600">Update the student information below.</p></div>

    <form action="{{ route('students.update', $student) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')

        <x-students.form :student="$student" />

        <div class="form-actions"><button type="submit" class="btn">Update Student</button><a href="{{ route('students.show', $student) }}">Cancel</a></div>
    </form>
</x-layouts.app>
