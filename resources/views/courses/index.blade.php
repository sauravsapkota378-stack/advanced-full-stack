@extends('layouts.app')

@section('title', 'Courses')
@section('breadcrumb', 'Courses')

@section('content')
    <div class="page-heading">
        <div><div class="eyebrow">LEARNING</div><h1>Courses</h1><p>Maintain your course catalog and program details.</p></div>
        <a class="button button-primary" href="{{ route('courses.create') }}"><span class="plus">+</span> Add course</a>
    </div>

    <section class="list-panel">
        <div class="list-toolbar">
            <div><h2>Course catalog <span class="subtle-count">{{ $courses->total() }}</span></h2><p>Each course is managed independently during Week 1</p></div>
            <form class="toolbar-controls filter-controls" method="GET" action="{{ route('courses.index') }}">
                <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="{{ $search }}" placeholder="Search courses..." aria-label="Search courses"><button class="search-submit" type="submit">Search</button></label>
                <label class="filter-select"><span>Level</span><select name="difficulty" aria-label="Filter by difficulty"><option value="">All levels</option>@foreach (['Easy', 'Medium', 'Hard'] as $level)<option value="{{ $level }}" @selected($difficulty === $level)>{{ $level }}</option>@endforeach</select></label>
                <label class="filter-select"><span>Status</span><select name="status" aria-label="Filter by status"><option value="">All courses</option><option value="active" @selected($status === 'active')>Active</option><option value="inactive" @selected($status === 'inactive')>Inactive</option></select></label>
                <button class="button button-secondary filter-submit" type="submit">Apply</button>
                @if ($search || $difficulty || $status)<a class="clear-link" href="{{ route('courses.index') }}">Clear</a>@endif
            </form>
        </div>
        <div class="table-scroll"><table class="data-table"><thead><tr><th>COURSE</th><th>CATEGORY</th><th>DURATION</th><th>DIFFICULTY</th><th>STATUS</th><th class="right-align">ACTIONS</th></tr></thead>
            <tbody>
            @forelse ($courses as $course)
                <tr>
                    <td><a class="course-cell" href="{{ route('courses.show', $course) }}"><span class="course-mini-icon">{{ mb_substr($course->name, 0, 1) }}</span><span class="student-identity"><strong>{{ $course->name }}</strong><small>{{ \Illuminate\Support\Str::limit($course->description, 70) }}</small></span></a></td>
                    <td><span class="category-badge">{{ $course->category }}</span></td>
                    <td class="table-secondary">{{ $course->duration }}</td>
                    <td><span class="difficulty-badge difficulty-{{ strtolower($course->difficulty) }}">{{ $course->difficulty }}</span></td>
                    <td><span class="status-pill {{ $course->is_active ? 'active' : 'inactive' }}">{{ $course->is_active ? 'Active' : 'Inactive' }}</span></td>
                    <td><div class="row-actions"><a class="icon-button" href="{{ route('courses.show', $course) }}" aria-label="View {{ $course->name }}"><span>↗</span></a><a class="icon-button" href="{{ route('courses.edit', $course) }}" aria-label="Edit {{ $course->name }}"><span>✎</span></a><form method="POST" action="{{ route('courses.destroy', $course) }}" onsubmit="return confirm('Delete {{ addslashes($course->name) }}? This cannot be undone.')">@csrf @method('DELETE')<button class="icon-button danger-hover" type="submit" aria-label="Delete {{ $course->name }}"><span>×</span></button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="6"><div class="empty-state"><span class="empty-icon">▣</span><strong>{{ $search || $difficulty || $status ? 'No courses match these filters' : 'No courses yet' }}</strong><p>{{ $search || $difficulty || $status ? 'Try changing your search or filters.' : 'Add your first course to build your catalog.' }}</p>@unless ($search || $difficulty || $status)<a class="button button-primary" href="{{ route('courses.create') }}">Add course</a>@endunless</div></td></tr>
            @endforelse
            </tbody></table></div>
        @if ($courses->hasPages())<div class="pagination">{{ $courses->links() }}</div>@endif
    </section>
@endsection
