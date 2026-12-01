<x-layout title="Edit profile">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit profile</h1>

        <form
            method="POST"
            action="{{ route('profile.update') }}"
            class="journal-form"
            data-kind="profile"
            x-data="clientForm"
            @submit="submit($event)"
            novalidate
        >
            @csrf
            @method('PATCH')
            <x-form-errors />

            <div>
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    value="{{ old('username', $user->username) }}"
                    minlength="3"
                    maxlength="50"
                    required
                    autocomplete="username"
                >
            </div>

            <div>
                <label for="email">Email address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email', $user->email) }}"
                    maxlength="254"
                    required
                    autocomplete="email"
                >
            </div>

            <p>
                To change your password, complete all three password fields.
                Otherwise leave them empty.
            </p>

            <div>
                <label for="current_password">Current password</label>
                <input
                    id="current_password"
                    name="current_password"
                    type="password"
                    autocomplete="current-password"
                >
            </div>

            <div>
                <label for="password">New password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                >
            </div>

            <div>
                <label for="password_confirmation">Confirm new password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                >
            </div>

            <button type="submit" class="button" :disabled="busy">
                Save profile
            </button>
        </form>
    </section>
</x-layout>