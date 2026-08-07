@extends('layouts.app')

@section('content')
<div class="w-full max-w-md">
    <div class="card p-8">
        <div class="mb-6 text-center">
            <h2 class="text-2xl font-bold text-gray-800">
                {{ config('app.name', 'SETEC INSTITUTE HRMS') }}
            </h2>
            <p class="mt-2 text-sm text-gray-600">Sign in to your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div class="space-y-4">
                <div>
                    <label for="email" class="form-label">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}"
                        placeholder="Email address" class="form-input @error('email') border-danger-500 @enderror">
                    @error('email')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="form-label">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required
                        placeholder="Password"
                        class="form-input @error('password') border-danger-500 @enderror">
                    @error('password')
                        <p class="form-error">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="mt-6 flex items-center justify-between">
                <div class="flex items-center gap-2">
                    <input id="remember" name="remember" type="checkbox"
                        {{ old('remember') ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-primary-600 focus:ring-primary-500">
                    <label for="remember" class="text-sm text-gray-700">Remember me</label>
                </div>

                @if (Route::has('password.request'))
                    <div>
                        <a href="#" class="text-sm text-primary-600 hover:underline">Forgot your password?</a>
                    </div>
                @endif
            </div>

            <div class="mt-6">
                <button type="submit" class="btn-primary w-full">
                    Sign In
                </button>
            </div>

            <div class="mt-6 text-center text-xs text-gray-500">
                <p>Demo accounts:</p>
                <div class="mt-2 space-y-1">
                    <div>Admin: <span class="font-mono text-gray-600">admin@setec.edu / password</span></div>
                    <div>HR: <span class="font-mono text-gray-600">hr@setec.edu / password</span></div>
                    <div>Employee: <span class="font-mono text-gray-600">employee@setec.edu / password</span></div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
