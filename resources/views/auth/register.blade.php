<x-layout title="Create an account">
    <section
        class="mx-auto max-w-lg rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="register-heading"
    >
        <h1 id="register-heading" class="text-2xl font-bold">
            Create an account
        </h1>

        <p class="mt-2 text-slate-600">
            Join Photo Journal to publish and manage your photos.
        </p>

        <form
            id="register-form"
            action="{{ url('/register') }}"
            method="POST"
            class="mt-6 space-y-5"
        >
            @csrf

            <div>
                <label for="username" class="block font-medium">
                    Username
                </label>

                <input
                    id="username"
                    name="username"
                    type="text"
                    value="{{ old('username') }}"
                    autocomplete="username"
                    minlength="3"
                    maxlength="50"
                    pattern="[a-z0-9_]+"
                    aria-describedby="username-help username-error"
                    aria-invalid="{{ $errors->has('username') ? 'true' : 'false' }}"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >

                <p id="username-help" class="mt-1 text-sm text-slate-600">
                    Use 3–50 lowercase letters, numbers or underscores.
                </p>

                <p id="username-error" class="mt-1 text-sm text-red-700">
                    @error('username')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div>
                <label for="email" class="block font-medium">
                    Email address
                </label>

                <input
                    id="email"
                    name="email"
                    type="email"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    maxlength="254"
                    aria-describedby="email-error"
                    aria-invalid="{{ $errors->has('email') ? 'true' : 'false' }}"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >

                <p id="email-error" class="mt-1 text-sm text-red-700">
                    @error('email')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div>
                <label for="password" class="block font-medium">
                    Password
                </label>

                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="72"
                    aria-describedby="password-help password-error"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >

                <p id="password-help" class="mt-1 text-sm text-slate-600">
                    Use at least 8 characters.
                </p>

                <p id="password-error" class="mt-1 text-sm text-red-700">
                    @error('password')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <div>
                <label for="password_confirmation" class="block font-medium">
                    Confirm password
                </label>

                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    autocomplete="new-password"
                    minlength="8"
                    maxlength="72"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >
            </div>

            <button
                type="submit"
                class="w-full rounded-lg bg-teal-700 px-4 py-3 font-medium text-white hover:bg-teal-800"
            >
                Create account
            </button>
        </form>

        <p class="mt-5 text-sm text-slate-600">
            Already have an account?
            <a href="{{ url('/login') }}" class="text-teal-700 underline">
                Log in
            </a>
        </p>
    </section>
</x-layout>