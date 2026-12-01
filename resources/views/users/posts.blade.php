<x-layout :title="'Posts by '.$user->username">
    <a class="link" href="{{ route('home') }}">Back to latest posts</a>

    <h1 class="mt-6 text-3xl font-bold">Posts by {{ $user->username }}</h1>
    <p class="mt-3">{{ $posts->total() }} posts</p>

    <section class="mt-6" aria-label="Published posts">
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p>This author has not published any posts yet.</p>
            @endforelse
        </div>

        <div class="mt-6">{{ $posts->links() }}</div>
    </section>

    <x-gallery
        :endpoint="route('api.posts.author', $user)"
        :heading="'Images by '.$user->username"
    />
</x-layout>