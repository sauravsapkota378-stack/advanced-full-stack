@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="mb-6"><p class="text-sm font-medium text-blue-600">Course catalogue</p><h1 class="mt-1 text-3xl font-bold tracking-tight text-gray-900">Course Details</h1></div>

    <div class="w-full max-w-3xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        <dl class="grid grid-cols-1 gap-5 md:grid-cols-2">
            <div><dt class="text-sm text-gray-500">ID</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->id }}</dd></div>
            <div><dt class="text-sm text-gray-500">Name</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->name }}</dd></div>
            <div class="md:col-span-2"><dt class="text-sm text-gray-500">Description</dt><dd class="mt-1 text-gray-900">{{ $course->description }}</dd></div>
            <div><dt class="text-sm text-gray-500">Duration</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->duration }} weeks</dd></div>
            <div><dt class="text-sm text-gray-500">Fee</dt><dd class="mt-1 font-semibold text-gray-900">{{ number_format($course->fee, 2) }}</dd></div>
            <div><dt class="text-sm text-gray-500">Difficulty</dt><dd class="mt-1 font-semibold capitalize text-gray-900">{{ $course->difficulty }}</dd></div>
            <div><dt class="text-sm text-gray-500">Active</dt><dd class="mt-1 font-semibold text-gray-900">{{ $course->is_active ? 'Yes' : 'No' }}</dd></div>
        </dl>

        <div class="mt-8 flex flex-wrap gap-3 border-t border-gray-200 pt-5"><a href="{{ route('courses.edit', $course) }}" class="inline-flex rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Edit Course</a><a class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Back to Courses</a></div>
    </div>
@endsection
