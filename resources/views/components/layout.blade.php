@props(['title' => 'Home'])

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title }} | Photo Journal</title>

    @vite([
        'resources/css/app.css',
        'resources/scss/journal.scss',
        'resources/js/app.js'
    ])
</head>

<body class="min-h-screen bg-slate-50 text-slate-900 antialiased">
    <a href="#main-content" class="skip-link">Skip to content</a>

    <script id="initial-user" type="application/json">{!! json_encode(auth()->user()?->only('id', 'username', 'email', 'is_admin'), JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) !!}</script>

    <header class="border-b border-slate-200 bg-white">
        <nav
            class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-4 px-4 py-5"
            aria-label="Main navigation"
            x-data="navigation"
        >
            <a href="{{ route('home') }}" class="text-xl font-bold text-teal-700">
                Photo Journal
            </a>

            <div class="flex flex-wrap items-center gap-4">
                <a href="{{ route('home') }}">Home</a>

                <div x-cloak x-show="!$store.auth.user" class="flex items-center gap-4">
                    <a href="{{ route('login') }}">Log in</a>
                    <a href="{{ route('register') }}" class="button">Register</a>
                </div>

                <div x-cloak x-show="$store.auth.user" class="flex flex-wrap items-center gap-4">
                    <a href="{{ route('dashboard') }}">Dashboard</a>

                    <div
                        class="account-menu"
                        @click.outside="close()"
                        @keydown.escape.window="close()"
                    >
                        <button
                            type="button"
                            @click="toggle()"
                            :aria-expanded="open"
                            aria-controls="account-menu-items"
                            class="link"
                        >
                            <span x-text="$store.auth.user?.username || 'Account'"></span>
                        </button>

                        <div
                            id="account-menu-items"
                            class="menu-items"
                            x-show="open"
                            x-cloak
                        >
                            <a href="{{ route('profile.edit') }}">Edit profile</a>

                            <a
                                href="{{ route('admin.dashboard') }}"
                                x-show="$store.auth.user?.is_admin"
                            >
                                Administration
                            </a>

                            <form
                                method="POST"
                                action="{{ route('logout') }}"
                                x-data="clientForm"
                                @submit="submit($event)"
                            >
                                @csrf
                                <button type="submit" :disabled="busy">Log out</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </nav>

        <noscript>
            <p class="mx-auto max-w-6xl px-4 pb-4">
                JavaScript enables the live galleries.
                <a class="link" href="{{ route('dashboard') }}">Dashboard</a>
                <a class="link" href="{{ route('login') }}">Log in</a>
            </p>
        </noscript>
    </header>

    <main id="main-content" class="mx-auto max-w-6xl px-4 py-10" x-data>
        <div x-cloak x-show="$store.auth.error" class="error-list mb-6" role="alert">
            <span x-text="$store.auth.error"></span>
            <a href="{{ route('login') }}" class="link">Log in</a>
        </div>

        @if(session('success'))
            <div
                role="status"
                class="mb-6 rounded-lg border border-green-300 bg-green-50 p-4 text-green-800"
            >
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div role="alert" class="error-list mb-6">
                <p class="font-bold">Please check the following:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{ $slot }}
    </main>

    <footer class="border-t border-slate-200 bg-white">
        <p class="mx-auto max-w-6xl px-4 py-5 text-sm text-slate-600">
            Photo Journal · Emon Aryal · IT7744
        </p>
    </footer>
</body>
</html>