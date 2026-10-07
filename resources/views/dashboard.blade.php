@extends('layouts.app')

@section('title', 'Overview')
@section('breadcrumb', 'Overview')

@section('content')
    <div class="page-heading">
        <div><div class="eyebrow">YOUR CAMPUS AT A GLANCE</div><h1>Welcome to Coursecraft <span class="wave">✦</span></h1><p>Your Week 1 workspace for student and course records.</p></div>
        <a class="button button-primary" href="{{ route('students.create') }}"><span class="plus">+</span> Add a student</a>
    </div>

    <section class="stats-grid" aria-label="Institute statistics">
        <article class="stat-card"><div class="stat-top"><span class="stat-icon mint">♙</span><span class="stat-caption">PEOPLE</span></div><div class="stat-label">Total students</div><div class="stat-value">{{ number_format($studentCount) }}</div><div class="stat-footnote">Learners in your directory</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-icon lavender">▣</span><span class="stat-caption">LEARNING</span></div><div class="stat-label">Courses available</div><div class="stat-value">{{ number_format($courseCount) }}</div><div class="stat-footnote">Programs in your catalog</div></article>
        <article class="stat-card"><div class="stat-top"><span class="stat-icon peach">✓</span><span class="stat-caption">CURRENT</span></div><div class="stat-label">Active courses</div><div class="stat-value">{{ number_format($activeCourseCount) }}</div><div class="stat-footnote">Currently offered programs</div></article>
    </section>

    <section class="dashboard-grid">
        <article class="panel">
            <div class="panel-heading"><div><h2>Recently added students</h2><p>Your latest learner records</p></div><a class="text-button" href="{{ route('students.index') }}">View all <span>↗</span></a></div>
            @forelse ($recentStudents as $student)
                <a class="record-row" href="{{ route('students.show', $student) }}"><span class="person-avatar">{{ collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span><span class="record-copy"><strong>{{ $student->name }}</strong><small>{{ $student->email }}</small></span><span class="record-date">{{ $student->created_at->format('M j') }}</span></a>
            @empty
                <div class="empty-inline">Your new student records will appear here.</div>
            @endforelse
        </article>
        <article class="panel">
            <div class="panel-heading"><div><h2>Course catalog</h2><p>Independent course records for Week 1</p></div><a class="text-button" href="{{ route('courses.index') }}">View all <span>↗</span></a></div>
            @forelse ($recentCourses as $course)
                <a class="record-row" href="{{ route('courses.show', $course) }}"><span class="course-mini-icon">{{ mb_substr($course->name, 0, 1) }}</span><span class="record-copy"><strong>{{ $course->name }}</strong><small>{{ $course->category }} · {{ $course->duration }}</small></span><span class="status-pill {{ $course->is_active ? 'active' : 'inactive' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></a>
            @empty
                <div class="empty-inline">Your course catalog is ready for its first record.</div>
            @endforelse
        </article>
    </section>

    <section class="welcome-banner"><div class="welcome-mark">✦</div><div><strong>A solid foundation, one record at a time.</strong><p>Create, view, edit, and delete student or course records. Their relationship comes in a later workshop.</p></div><a class="welcome-action" href="{{ route('courses.create') }}">Add a course <span>↗</span></a></section>
@endsection
