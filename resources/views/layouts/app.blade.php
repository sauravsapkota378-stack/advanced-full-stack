<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Overview') · Coursecraft</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
<div class="app-shell">
    <aside class="sidebar">
        <a class="brand" href="{{ route('dashboard') }}"><span class="brand-mark">C</span><span>coursecraft<span class="brand-dot">.</span></span></a>
        <div class="workspace-switch"><span class="workspace-avatar">N</span><span class="workspace-copy"><strong>Northstar Academy</strong><small>Training institute</small></span><span class="switch-chevron">⌄</span></div>
        <div class="nav-label">WORKSPACE</div>
        <nav class="main-nav" aria-label="Main navigation">
            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}"><span class="nav-icon">◫</span><span>Overview</span></a>
            <a class="nav-link {{ request()->routeIs('students.*') ? 'active' : '' }}" href="{{ route('students.index') }}"><span class="nav-icon">♙</span><span>Students</span></a>
            <a class="nav-link {{ request()->routeIs('courses.*') ? 'active' : '' }}" href="{{ route('courses.index') }}"><span class="nav-icon">▣</span><span>Courses</span></a>
        </nav>
        <div class="sidebar-note"><span>WEEK 01</span><strong>Build the foundation</strong><p>Manage student and course records with confidence.</p></div>
        <div class="sidebar-spacer"></div>
        <div class="sidebar-profile"><span class="profile-avatar">NA</span><span class="profile-copy"><strong>Northstar Admin</strong><small>Institute manager</small></span></div>
    </aside>
    <main class="main-area">
        <header class="topbar"><div class="breadcrumb"><span>Workspace</span><span class="crumb-divider">/</span><strong>@yield('breadcrumb', 'Overview')</strong></div><span class="topbar-date">{{ now()->format('M j, Y') }}</span></header>
        <div class="page-content">
            @if (session('success'))
                <div class="flash flash-success" role="status"><span class="flash-check">✓</span>{{ session('success') }}</div>
            @endif
            @if ($errors->any())
                <div class="flash flash-error" role="alert"><strong>Please check the form:</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            @yield('content')
        </div>
    </main>
</div>
</body>
</html>
