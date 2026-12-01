<x-layout title="Dashboard">
    <section class="panel" aria-labelledby="dashboard-heading">
        <h1 id="dashboard-heading" class="text-2xl font-bold">
            Welcome, {{ auth()->user()->username }}
        </h1>

        <p class="mt-3">Manage your Photo Journal posts here.</p>
        <p class="mt-2">Email: {{ auth()->user()->email }}</p>

        <a class="button mt-5" href="{{ route('posts.create') }}">
            Create a post
        </a>
    </section>

    <section class="mt-10" aria-labelledby="my-posts-heading">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 id="my-posts-heading" class="text-2xl font-bold">My posts</h2>
            <p>{{ $posts->total() }} {{ $posts->total() === 1 ? 'post' : 'posts' }}</p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p>
                    You have not published any posts yet.
                    Use the Create a post button to get started.
                </p>
            @endforelse
        </div>

        <div class="mt-6">{{ $posts->links() }}</div>
    </section>

    <section class="panel mt-10" aria-labelledby="publish-heading">
        <h2 id="publish-heading" class="mb-6 text-2xl font-bold">
            Publish a photo
        </h2>

        <x-photo-form :action="route('posts.store')" :async="true" />
    </section>

    <x-gallery
        :endpoint="route('api.posts.mine')"
        heading="My Images"
        :private="true"
    />
</x-layout>