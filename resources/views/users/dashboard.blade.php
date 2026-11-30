<x-layout title="Dashboard">
    <section class="rounded-xl border border-slate-200 bg-white p-6">
        <h1 class="text-2xl font-bold">
            Welcome, {{ auth()->user()->username }}
        </h1>

        <p class="mt-3 text-slate-600">
            You are signed in to Photo Journal.
        </p>

        <p class="mt-2 text-slate-600">
            Email: {{ auth()->user()->email }}
        </p>
    </section>
</x-layout>