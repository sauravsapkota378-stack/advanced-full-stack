@extends('layouts.app')

@section('title', 'Students')
@section('breadcrumb', 'Students')

@section('content')
    <div class="page-heading">
        <div><div class="eyebrow">PEOPLE</div><h1>Students</h1><p>Keep your learner records organized and up to date.</p></div>
        <a class="button button-primary" href="{{ route('students.create') }}"><span class="plus">+</span> Add student</a>
    </div>

    <section class="list-panel">
        <div class="list-toolbar">
            <div><h2>All students <span class="subtle-count">{{ $students->total() }}</span></h2><p>A directory of learners at your institute</p></div>
            <form class="toolbar-controls" method="GET" action="{{ route('students.index') }}">
                <label class="search-box"><span aria-hidden="true">⌕</span><input type="search" name="search" value="{{ $search }}" placeholder="Search students..." aria-label="Search students"><button class="search-submit" type="submit">Search</button></label>
                @if ($search)<a class="clear-link" href="{{ route('students.index') }}">Clear</a>@endif
            </form>
        </div>
        <div class="table-scroll"><table class="data-table"><thead><tr><th>STUDENT</th><th>EMAIL</th><th>PHONE</th><th>DATE OF BIRTH</th><th class="right-align">ACTIONS</th></tr></thead>
            <tbody>
            @forelse ($students as $student)
                <tr>
                    <td><a class="student-cell" href="{{ route('students.show', $student) }}"><span class="person-avatar">{{ collect(explode(' ', $student->name))->map(fn ($part) => mb_substr($part, 0, 1))->take(2)->implode('') }}</span><span class="student-identity"><strong>{{ $student->name }}</strong><small>Added {{ $student->created_at->format('M j, Y') }}</small></span></a></td>
                    <td class="table-secondary">{{ $student->email }}</td><td class="table-secondary">{{ $student->phone ?: '—' }}</td><td class="table-secondary">{{ $student->date_of_birth?->format('M j, Y') ?? '—' }}</td>
                    <td><div class="row-actions"><a class="icon-button" href="{{ route('students.show', $student) }}" aria-label="View {{ $student->name }}"><span>↗</span></a><a class="icon-button" href="{{ route('students.edit', $student) }}" aria-label="Edit {{ $student->name }}"><span>✎</span></a><form method="POST" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Delete {{ addslashes($student->name) }}? This cannot be undone.')">@csrf @method('DELETE')<button class="icon-button danger-hover" type="submit" aria-label="Delete {{ $student->name }}"><span>×</span></button></form></div></td>
                </tr>
            @empty
                <tr><td colspan="5"><div class="empty-state"><span class="empty-icon">♙</span><strong>{{ $search ? 'No students match your search' : 'No students yet' }}</strong><p>{{ $search ? 'Try a different name, email, or phone number.' : 'Add your first student to start building your directory.' }}</p>@unless ($search)<a class="button button-primary" href="{{ route('students.create') }}">Add student</a>@endunless</div></td></tr>
            @endforelse
            </tbody></table></div>
        @if ($students->hasPages())<div class="pagination">{{ $students->links() }}</div>@endif
    </section>
@endsection
