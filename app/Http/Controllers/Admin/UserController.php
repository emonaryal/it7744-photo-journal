<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\AccountService;
use App\Support\InputRules;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(): View
    {
        return view('admin.users.index', [
            'users' => User::withCount('posts')
                ->orderBy('username')
                ->paginate(10),
        ]);
    }

    public function show(User $user): View
    {
        return view('admin.users.show', [
            'user' => $user->loadCount('posts'),
        ]);
    }

    public function create(): View
    {
        return view('admin.users.create');
    }

    public function edit(User $user): View
    {
        return view('admin.users.edit', compact('user'));
    }

    public function confirmDelete(User $user): View
    {
        return view('admin.users.delete', [
            'user' => $user->loadCount('posts'),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateAccount($request);

        try {
            $user = new User;
            $user->fill([
                'name' => $data['username'],
                'username' => $data['username'],
                'email' => $data['email'],
                'password' => $data['password'],
            ]);
            $user->is_admin = (bool) $data['is_admin'];
            $user->save();
        } catch (UniqueConstraintViolationException) {
            $this->duplicate();
        }

        return to_route('admin.users.index')->with(
            'success',
            'The user was created successfully.'
        );
    }

    public function update(
        Request $request,
        User $user,
        AccountService $accounts
    ): RedirectResponse {
        $data = $this->validateAccount($request, $user);

        try {
            $accounts->update($request->user(), $user, $data);
        } catch (UniqueConstraintViolationException) {
            $this->duplicate();
        }

        return to_route('admin.users.show', $user)->with(
            'success',
            'The user was updated successfully.'
        );
    }

    public function destroy(
        Request $request,
        User $user,
        AccountService $accounts
    ): RedirectResponse {
        $accounts->delete($request->user(), $user);

        return to_route('admin.users.index')->with(
            'success',
            'The user was deleted successfully.'
        );
    }

    private function validateAccount(
        Request $request,
        ?User $user = null
    ): array {
        $request->merge([
            'username' => is_string($request->username)
                ? Str::lower(trim($request->username))
                : $request->username,
            'email' => is_string($request->email)
                ? Str::lower(trim($request->email))
                : $request->email,
        ]);

        return $request->validate(InputRules::identity($user) + [
            'password' => InputRules::password($user === null),
            'is_admin' => ['required', 'boolean'],
        ]);
    }

    private function duplicate(): never
    {
        throw ValidationException::withMessages([
            'email' => 'That username or email is already registered.',
        ]);
    }
}