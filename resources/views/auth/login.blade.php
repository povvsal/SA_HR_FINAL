@extends('layouts.app')

@section('content')
<div>
    <div>
        <div>
            <h2>
                {{ config('app.name', 'SETEC INSTITUTE HRMS') }}
            </h2>
            <p>Sign in to your account</p>
        </div>

        <form method="POST" action="{{ route('login') }}">
            @csrf

            <div>
                <div>
                    <label for="email">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required value="{{ old('email') }}" placeholder="Email address">
                    @error('email')
                        <p>{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password">Password</label>
                    <input id="password" name="password" type="password" autocomplete="current-password" required placeholder="Password">
                    @error('password')
                        <p>{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <div>
                    <input id="remember" name="remember" type="checkbox"
                        {{ old('remember') ? 'checked' : '' }}>
                    <label for="remember"> Remember me
                    </label>
                </div>

                @if (Route::has('password.request'))
                    <div>
                        <a href="#"> Forgot your password?
                        </a>
                    </div>
                @endif
            </div>

            <div>
                <button type="submit"> Sign In
                </button>
            </div>

            <div>
                <p> Demo accounts:
                </p>
                <div>
                    <div>Admin: admin@setec.edu / password</div>
                    <div>HR: hr@setec.edu / password</div>
                    <div>Employee: employee@setec.edu / password</div>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
