@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Photo Journal</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <header class="border-b border-slate-200 bg-white">
        <nav
            class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5"
            aria-label="Main navigation"
        >
            <a href="{{ url('/') }}" class="text-xl font-bold text-teal-700">
                Photo Journal
            </a>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ url('/') }}" class="hover:underline">
                    Home
                </a>

                @guest
                    <a href="{{ url('/login') }}" class="hover:underline">
                        Log in
                    </a>

                    <a
                        href="{{ url('/register') }}"
                        class="rounded-lg bg-teal-700 px-4 py-2 text-white hover:bg-teal-800"
                    >
                        Register
                    </a>
                @endguest

                @auth
                    <a href="{{ url('/dashboard') }}" class="hover:underline">
                        Dashboard
                    </a>

                    <span>{{ auth()->user()->username }}</span>

                    <form action="{{ url('/logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="hover:underline">
                            Log out
                        </button>
                    </form>

                                    @if (auth()->user()->is_admin)
                    <a href="{{ route('admin.dashboard') }}">
                        Administration
                    </a>
                @endif
                @endauth
            </div>
        </nav>
    </header>

    <main class="mx-auto max-w-6xl px-4 py-10">
        @if (session('success'))
            <div
                role="status"
                class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800"
            >
                {{ session('success') }}
            </div>
        @endif

        @error('registration')
            <div
                role="alert"
                class="mb-6 rounded-lg border border-red-300 bg-red-50 p-4 text-red-800"
            >
                {{ $message }}
            </div>
        @enderror

        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <p class="mx-auto max-w-6xl px-4 py-5 text-sm text-slate-600">
            Photo Journal
        </p>
    </footer>
</body>
</html>