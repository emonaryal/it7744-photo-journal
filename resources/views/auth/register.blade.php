<x-layout title="Create an account">
    <section class="panel mx-auto max-w-lg">
        <h1 class="text-2xl font-bold">Create an account</h1>

        <p class="mt-2">
            Join Photo Journal to publish and manage your photos.
        </p>

        <form
            id="register-form"
            method="POST"
            action="{{ route('register.store') }}"
            class="journal-form mt-6"
            x-data="clientForm"
            @submit="submit($event)"
            novalidate
        >
            @csrf
            <x-form-errors />

            <div>
                <label for="username">Username</label>
                <input
                    id="username"
                    name="username"
                    value="{{ old('username') }}"
                    minlength="3"
                    maxlength="50"
                    pattern="[a-z0-9_]+"
                    autocomplete="username"
                    required
                >
                <p class="help">Use 3-50 lowercase letters, numbers or underscores.</p>
            </div>

            <div>
                <label for="email">Email address</label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    maxlength="254"
                    autocomplete="email"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                >
            </div>

            <div>
                <label for="password_confirmation">Confirm password</label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    minlength="8"
                    maxlength="72"
                    autocomplete="new-password"
                    required
                >
            </div>

            <button type="submit" class="button" :disabled="busy">
                Create account
            </button>
        </form>

        <p class="mt-5">
            Already have an account?
            <a class="link" href="{{ route('login') }}">Log in</a>
        </p>
    </section>
</x-layout>