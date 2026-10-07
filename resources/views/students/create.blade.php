@extends('layouts.app')
@section('title', 'Add student')
@section('breadcrumb')<a href="{{ route('students.index') }}">Students</a><span class="crumb-divider">/</span><strong>Add student</strong>@endsection
@section('content')
    <div class="page-heading"><div><div class="eyebrow">PEOPLE · NEW RECORD</div><h1>Add a student</h1><p>Enter the learner's information below. Required fields are marked with an asterisk.</p></div></div>
    <section class="form-panel"><form method="POST" action="{{ route('students.store') }}">@csrf @include('students._form')<div class="form-actions"><a class="button button-secondary" href="{{ route('students.index') }}">Cancel</a><button class="button button-primary" type="submit">Create student</button></div></form></section>
@endsection
