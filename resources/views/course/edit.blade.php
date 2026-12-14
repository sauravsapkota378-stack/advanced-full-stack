@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-medium text-blue-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Edit Course</h1>
        <p class="mt-2 text-slate-600">Update the course information below.</p>
    </div>

    <form action="{{ route('courses.update', $course) }}" method="POST" class="form-card">
        @csrf
        @method('PUT')

        @include('course._form')

        <div class="form-actions">
            <button type="submit" class="btn">Update Course</button>
            <a href="{{ route('courses.show', $course) }}">Cancel</a>
        </div>
    </form>
@endsection
