<x-layouts.app title="Login">
    <div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Welcome back</h1><p class="mt-2 text-slate-600">Sign in to manage your training institute.</p></div>

    @if($errors->any())
        <div role="alert" class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('login') }}" method="POST" class="form-card">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>
        <div class="form-actions"><button type="submit" class="btn">Login</button><a href="{{ route('register') }}">Create an account</a></div>
    </form>
</x-layouts.app>
