<x-layouts.app title="Login">
    <div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Welcome back</h1><p class="mt-2 text-slate-600">Sign in to manage your training institute.</p></div>

    @if($errors->any())
        <div role="alert" class="mb-6 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="mx-auto w-full max-w-md rounded-lg border border-gray-200 bg-white p-5 shadow-sm sm:p-8">
        @csrf
        <div class="mb-5">
            <label for="email" class="mb-2 block text-sm font-medium text-gray-700">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="mb-5">
            <label for="password" class="mb-2 block text-sm font-medium text-gray-700">Password</label>
            <input id="password" name="password" type="password" required class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
        </div>
        <div class="flex flex-wrap items-center gap-3 border-t border-gray-200 pt-5"><button type="submit" class="inline-flex cursor-pointer rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Login</button><a class="text-sm font-semibold text-blue-600 hover:text-blue-700" href="{{ route('register') }}">Create an account</a></div>
    </form>
</x-layouts.app>
