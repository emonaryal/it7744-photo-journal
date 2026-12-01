<x-layout title="Home">
    <section class="panel">
        <h1 class="text-3xl font-bold">Welcome to Photo Journal</h1>

        <p class="mt-4 text-lg text-slate-600">
            Share your photos and discover moments captured by others.
        </p>

        @guest
            <a class="button mt-6" href="{{ route('register') }}">
                Create an account
            </a>
        @endguest

        @auth
            <a class="button mt-6" href="{{ route('dashboard') }}">
                Open your dashboard
            </a>
        @endauth
    </section>

    <section class="mt-10" aria-labelledby="latest-posts-heading">
        <div class="mb-5 flex items-center justify-between gap-4">
            <h2 id="latest-posts-heading" class="text-2xl font-bold">
                Latest posts
            </h2>
            <p>{{ $posts->total() }} posts</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p>No posts have been published yet.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $posts->links() }}</div>
    </section>

    <x-gallery :endpoint="route('api.posts.index')" heading="Latest Images" />
</x-layout>