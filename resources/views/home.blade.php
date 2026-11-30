<x-layout title="Home">
    <section class="rounded-xl border border-slate-200 bg-white p-8">
        <h1 class="text-3xl font-bold">
            Welcome to Photo Journal
        </h1>

        <p class="mt-4 text-lg text-slate-600">
            Share your photos and discover moments captured by others.
        </p>

        @guest
            <a
                href="{{ route('register') }}"
                class="mt-6 inline-block rounded-lg bg-teal-700 px-5 py-3 text-white hover:bg-teal-800"
            >
                Create an account
            </a>
        @endguest

        @auth
            <a
                href="{{ route('dashboard') }}"
                class="mt-6 inline-block rounded-lg bg-teal-700 px-5 py-3 text-white hover:bg-teal-800"
            >
                Open your dashboard
            </a>
        @endauth
    </section>
</x-layout>