@props(['title' => 'Home'])
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>{{ $title }} | Training Institute</title>
@vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-gray-50 text-gray-800 antialiased">
<div class="flex min-h-screen flex-col">
    <x-navbar />

    <div class="flex min-w-0 flex-1 flex-col">
        <main class="flex-1 px-4 py-6 sm:px-6 lg:px-8">
            <div class="mx-auto w-full max-w-7xl">
                <x-alert />
                {{ $slot }}
            </div>
        </main>
        <x-footer />
    </div>
</div>
</body>
</html>
