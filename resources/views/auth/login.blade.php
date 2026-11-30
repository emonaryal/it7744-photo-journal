<x-layout title="Log in">
    <section
        class="mx-auto max-w-lg rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="login-heading"
    >
        <h1 id="login-heading" class="text-2xl font-bold">
            Welcome back
        </h1>

        <p class="mt-2 text-slate-600">
            Log in to manage your photos.
        </p>

        <form
            id="login-form"
            action="{{ url('/login') }}"
            method="POST"
            class="mt-6 space-y-5"
        >
            @csrf

            <div>
                <label for="login" class="block font-medium">
                    Username or email
                </label>

                <input
                    id="login"
                    name="login"
                    type="text"
                    value="{{ old('login') }}"
                    autocomplete="username"
                    maxlength="254"
                    aria-describedby="login-error"
                    aria-invalid="{{ $errors->has('login') ? 'true' : 'false' }}"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >

                <p id="login-error" class="mt-1 text-sm text-red-700">
                    @error('login')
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
                    autocomplete="current-password"
                    aria-describedby="password-error"
                    aria-invalid="{{ $errors->has('password') ? 'true' : 'false' }}"
                    class="mt-1 w-full rounded-lg border border-slate-400 px-3 py-2"
                    required
                >

                <p id="password-error" class="mt-1 text-sm text-red-700">
                    @error('password')
                        {{ $message }}
                    @enderror
                </p>
            </div>

            <label for="remember" class="flex items-center gap-2">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                >

                <span>Remember me</span>
            </label>

            <button
                type="submit"
                class="w-full rounded-lg bg-teal-700 px-4 py-3 font-medium text-white hover:bg-teal-800"
            >
                Log in
            </button>
        </form>

        <p class="mt-5 text-sm text-slate-600">
            Need an account?
            <a href="{{ url('/register') }}" class="text-teal-700 underline">
                Register
            </a>
        </p>
    </section>
</x-layout>