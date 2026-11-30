<?php

namespace App\Http\Controllers;

use App\Models\User;
use Closure;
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
        $validated = $request->validate([
            'username' => [
                'bail',
                'required',
                'string',
                'min:3',
                'max:50',
                'regex:/\A[a-z0-9_]+\z/',
                'unique:users,username',
            ],
            'email' => [
                'bail',
                'required',
                'string',
                'email',
                'max:254',
                'unique:users,email',
            ],
            'password' => [
                'bail',
                'required',
                'string',
                'min:8',
                'confirmed',
                function (string $attribute, mixed $value, Closure $fail): void {
                    if (strlen($value) > 72) {
                        $fail('The password must not exceed 72 bytes.');
                    }
                },
            ],
        ]);

        try {
            User::create([
                'name' => $validated['username'],
                'username' => $validated['username'],
                'email' => Str::lower($validated['email']),

                // The User model hashes the password.
                'password' => $validated['password'],
            ]);
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'registration' => 'That username or email is already registered.',
            ]);
        }

        return redirect()->route('login')->with(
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

        // Limit failed attempts for this login and IP address.
        $rateLimitKey = 'login:'.hash(
            'sha256',
            $login.'|'.$request->ip()
        );

        if (RateLimiter::tooManyAttempts($rateLimitKey, 5)) {
            $seconds = RateLimiter::availableIn($rateLimitKey);

            throw ValidationException::withMessages([
                'login' => "Too many attempts. Try again in {$seconds} seconds.",
            ]);
        }

        $loginField = str_contains($login, '@') ? 'email' : 'username';

        $credentials = [
            $loginField => $login,
            'password' => $validated['password'],
        ];

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            RateLimiter::increment($rateLimitKey, 60);

            throw ValidationException::withMessages([
                'login' => 'The login details are incorrect.',
            ]);
        }

        RateLimiter::clear($rateLimitKey);

        // Renew the session after successful authentication.
        $request->session()->regenerate();

        return redirect()->intended(route('dashboard'))->with(
            'success',
            'You are now logged in.'
        );
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with(
            'success',
            'You have been logged out.'
        );
    }
}