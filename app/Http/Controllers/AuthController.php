<?php

namespace App\Http\Controllers;

use App\Http\Requests\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLoginForm(): View
    {
        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (! Auth::attempt($credentials, $remember)) {
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');
        }

        $request->session()->regenerate();

        return $this->redirectToDashboard($request);
    }

    protected function redirectToDashboard($request): RedirectResponse
    {
        $role = $request->user()->role;

        return match ($role) {
            'admin' => redirect()->intended(route('admin.dashboard')),
            'hr' => redirect()->intended(route('hr.dashboard')),
            'employee' => redirect()->intended(route('employee.dashboard')),
            default => redirect()->intended('/')->with('error', 'Unknown role.'),
        };
    }

    public function logout(): RedirectResponse
    {
        Auth::guard('web')->logout();

        request()->session()->invalidate();
        request()->session()->regenerateToken();

        return redirect()->route('login');
    }
}
