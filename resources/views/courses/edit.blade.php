@extends('layouts.app')
@section('title', 'Edit course')
@section('breadcrumb')<a href="{{ route('courses.index') }}">Courses</a><span class="crumb-divider">/</span><strong>Edit course</strong>@endsection
@section('content')
    <div class="page-heading"><div><div class="eyebrow">LEARNING · EDIT RECORD</div><h1>Edit course</h1><p>Update the details for {{ $course->name }}.</p></div></div>
    <section class="form-panel"><form method="POST" action="{{ route('courses.update', $course) }}">@csrf @method('PUT') @include('courses._form')<div class="form-actions"><a class="button button-secondary" href="{{ route('courses.show', $course) }}">Cancel</a><button class="button button-primary" type="submit">Save changes</button></div></form></section>
@endsection
