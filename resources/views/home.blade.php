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

    <section class="mt-10" aria-labelledby="latest-posts-heading">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 id="latest-posts-heading" class="text-2xl font-bold">
                Latest posts
            </h2>

            <p class="text-slate-600">
                {{ $posts->total() }} posts
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="col-span-full text-slate-600">
                    No posts have been published yet.
                </p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    </section>
</x-layout>