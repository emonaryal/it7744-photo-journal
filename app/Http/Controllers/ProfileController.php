<?php

namespace App\Http\Controllers;

use App\Support\InputRules;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        return view('users.profile', ['user' => $request->user()]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();

        $request->merge([
            'username' => is_string($request->username)
                ? Str::lower(trim($request->username))
                : $request->username,
            'email' => is_string($request->email)
                ? Str::lower(trim($request->email))
                : $request->email,
        ]);

        $data = $request->validate(InputRules::identity($user) + [
            'password' => InputRules::password(false),
            'current_password' => [
                'required_with:password',
                'nullable',
                'current_password',
            ],
            'is_admin' => ['prohibited'],
            'user_id' => ['prohibited'],
        ]);

        try {
            DB::transaction(function () use ($request, $user, $data) {
                $user->username = $data['username'];
                $user->name = $data['username'];

                if ($user->email !== $data['email']) {
                    $user->email_verified_at = null;
                }

                $user->email = $data['email'];

                if (! empty($data['password'])) {
                    $user->password = $data['password'];
                    $user->remember_token = Str::random(60);
                    $user->tokens()->delete();

                    DB::table('sessions')
                        ->where('user_id', $user->id)
                        ->where('id', '!=', $request->session()->getId())
                        ->delete();
                }

                $user->save();
            });
        } catch (UniqueConstraintViolationException) {
            throw ValidationException::withMessages([
                'email' => 'That username or email is already registered.',
            ]);
        }

        return to_route('profile.edit')->with(
            'success',
            'Your profile was updated successfully.'
        );
    }
}