@props(['user' => null, 'action'])

<form
    method="POST"
    action="{{ $action }}"
    class="journal-form"
    data-kind="account"
    x-data="clientForm"
    @submit="submit($event)"
    novalidate
>
    @csrf

    @if($user)
        @method('PATCH')
    @endif

    <x-form-errors />

    <div>
        <label for="username">Username</label>
        <input
            id="username"
            name="username"
            value="{{ old('username', $user?->username) }}"
            minlength="3"
            maxlength="50"
            required
            autocomplete="off"
        >
    </div>

    <div>
        <label for="email">Email address</label>
        <input
            id="email"
            name="email"
            type="email"
            value="{{ old('email', $user?->email) }}"
            maxlength="254"
            required
            autocomplete="off"
        >
    </div>

    <div>
        <label for="password">
            {{ $user ? 'New password (optional)' : 'Password' }}
        </label>
        <input
            id="password"
            name="password"
            type="password"
            minlength="8"
            maxlength="72"
            @required(!$user)
            autocomplete="new-password"
        >
        <p class="help">
            At least 8 characters and no more than 72 bytes.
            {{ $user ? 'Leave empty to keep the current password.' : '' }}
        </p>
    </div>

    <div>
        <label for="password_confirmation">Confirm password</label>
        <input
            id="password_confirmation"
            name="password_confirmation"
            type="password"
            minlength="8"
            maxlength="72"
            @required(!$user)
            autocomplete="new-password"
        >
    </div>

    <div>
        <label for="is_admin">Role</label>
        <select id="is_admin" name="is_admin" required>
            <option
                value="0"
                @selected((string) old('is_admin', $user?->is_admin ? '1' : '0') === '0')
            >
                Member
            </option>
            <option
                value="1"
                @selected((string) old('is_admin', $user?->is_admin ? '1' : '0') === '1')
            >
                Administrator
            </option>
        </select>
    </div>

    <div class="flex flex-wrap items-center gap-4">
        <button class="button" type="submit" :disabled="busy">
            {{ $user ? 'Save user' : 'Create user' }}
        </button>
        <a class="link" href="{{ route('admin.users.index') }}">Cancel</a>
    </div>
</form>