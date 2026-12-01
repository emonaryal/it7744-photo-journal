<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Support\InputRules;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function register(Request $request): RedirectResponse
    {
        $request->merge([
            'username' => is_string($request->username)
                ? Str::lower(trim($request->username))
                : $request->username,
            'email' => is_string($request->email)
                ? Str::lower(trim($request->email))
                : $request->email,
        ]);

        $validated = $request->validate(InputRules::identity() + [
            'password' => InputRules::password(),
            'is_admin' => ['prohibited'],
        ]);

        try {
            User::create([
                'name' => $validated['username'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'password' => $validated['password'],
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'registration' =>
                    'That username or email is already registered.',
            ]);
        }

        return to_route('login')->with(
            'success',
            'Your account was created successfully. Please log in.'
        );
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'login' => ['required', 'string', 'max:254'],
            'password' => ['required', 'string'],
            'remember' => ['sometimes', 'boolean'],
        ]);

        if (strlen($validated['password']) > 72) {
            throw ValidationException::withMessages([
                'password' => 'The password must not exceed 72 bytes.',
            ]);
        }

        $login = Str::lower(trim($validated['login']));
        $key = 'login:'.hash('sha256', $login.'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($key, 5)) {
            $seconds = RateLimiter::availableIn($key);

            throw ValidationException::withMessages([
                'login' =>
                    "Too many attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $field = str_contains($login, '@') ? 'email' : 'username';

        if (! Auth::attempt([
            $field => $login,
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            RateLimiter::increment($key, 60);

            throw ValidationException::withMessages([
                'login' => 'The login details are incorrect.',
            ]);
        }

        RateLimiter::clear($key);
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with(
            'success',
            'You are now logged in.'
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        $request->user()?->tokens()->delete();

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return to_route('home')->with(
            'success',
            'You have been logged out.'
        );
    }
}