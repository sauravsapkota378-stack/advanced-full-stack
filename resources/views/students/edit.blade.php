@extends('layouts.app')
@section('title', 'Edit student')
@section('breadcrumb')<a href="{{ route('students.index') }}">Students</a><span class="crumb-divider">/</span><strong>Edit student</strong>@endsection
@section('content')
    <div class="page-heading"><div><div class="eyebrow">PEOPLE · EDIT RECORD</div><h1>Edit student</h1><p>Update the details for {{ $student->name }}.</p></div></div>
    <section class="form-panel"><form method="POST" action="{{ route('students.update', $student) }}">@csrf @method('PUT') @include('students._form')<div class="form-actions"><a class="button button-secondary" href="{{ route('students.show', $student) }}">Cancel</a><button class="button button-primary" type="submit">Save changes</button></div></form></section>
@endsection
