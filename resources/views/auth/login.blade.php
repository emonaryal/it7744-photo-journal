<x-layout title="Log in">
    <section class="panel mx-auto max-w-lg">
        <h1 class="text-2xl font-bold">Welcome back</h1>
        <p class="mt-2">Log in to manage your photos.</p>

        <form
            id="login-form"
            method="POST"
            action="{{ route('login.store') }}"
            class="journal-form mt-6"
            x-data="clientForm"
            @submit="submit($event)"
            novalidate
        >
            @csrf
            <x-form-errors />

            <div>
                <label for="login">Username or email</label>
                <input
                    id="login"
                    name="login"
                    value="{{ old('login') }}"
                    maxlength="254"
                    autocomplete="username"
                    required
                >
            </div>

            <div>
                <label for="password">Password</label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    autocomplete="current-password"
                    required
                >
            </div>

            <label for="remember">
                <input
                    id="remember"
                    name="remember"
                    type="checkbox"
                    value="1"
                    @checked(old('remember'))
                >
                Remember me
            </label>

            <button type="submit" class="button" :disabled="busy">Log in</button>
        </form>

        <p class="mt-5">
            Need an account?
            <a class="link" href="{{ route('register') }}">Register</a>
        </p>
    </section>
</x-layout>