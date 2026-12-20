@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-medium text-blue-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Create Course</h1>
        <p class="mt-2 text-slate-600">Add a new course to your training catalogue.</p>
    </div>

    <form action="{{ route('courses.store') }}" method="POST" class="w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf

        @include('course._form')

        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Course</button>
            <a class="rounded-md border border-gray-300 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-50" href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
@endsection
