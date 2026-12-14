@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <div class="mb-6">
        <p class="text-sm font-medium text-blue-600">Course management</p>
        <h1 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">Create Course</h1>
        <p class="mt-2 text-slate-600">Add a new course to your training catalogue.</p>
    </div>

    <form action="{{ route('courses.store') }}" method="POST" class="form-card">
        @csrf

        @include('course._form')

        <div class="form-actions">
            <button type="submit" class="btn">Create Course</button>
            <a href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
@endsection
