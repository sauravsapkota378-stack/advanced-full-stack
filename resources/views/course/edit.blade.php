@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-medium text-blue-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
        <p class="mt-2 text-slate-600">Update the course information below.</p>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        @method('PUT')

        @include('course._form')

        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Update Course</button>
            <a class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
@endsection
