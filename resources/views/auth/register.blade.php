<x-layouts.app title="Register">
    <div class="mb-6"><h1 class="text-3xl font-bold tracking-tight text-slate-900">Create your account</h1><p class="mt-2 text-slate-600">Join the Training Institute management system.</p></div>

    @if($errors->any())
        <div role="alert" class="alert alert-error">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('register') }}" method="POST" class="form-card">
        @csrf
        <div class="form-group">
            <label for="name">Name</label>
            <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus>
        </div>
        <div class="form-group">
            <label for="email">Email</label>
            <input id="email" name="email" type="email" value="{{ old('email') }}" required>
        </div>
        <div class="form-group">
            <label for="password">Password</label>
            <input id="password" name="password" type="password" required>
        </div>
        <div class="form-group">
            <label for="password_confirmation">Confirm Password</label>
            <input id="password_confirmation" name="password_confirmation" type="password" required>
        </div>
        <div class="form-actions"><button type="submit" class="btn">Register</button><a href="{{ route('login') }}">Already have an account?</a></div>
    </form>
</x-layouts.app>
