@extends('layouts.app')
@section('title', 'Add course')
@section('breadcrumb')<a href="{{ route('courses.index') }}">Courses</a><span class="crumb-divider">/</span><strong>Add course</strong>@endsection
@section('content')
    <div class="page-heading"><div><div class="eyebrow">LEARNING · NEW RECORD</div><h1>Add a course</h1><p>Describe the program and choose its difficulty and availability.</p></div></div>
    <section class="form-panel"><form method="POST" action="{{ route('courses.store') }}">@csrf @include('courses._form')<div class="form-actions"><a class="button button-secondary" href="{{ route('courses.index') }}">Cancel</a><button class="button button-primary" type="submit">Create course</button></div></form></section>
@endsection
