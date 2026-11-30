<x-layout :title="'Posts by ' . $user->username">
    <a href="{{ route('home') }}" class="text-teal-700 underline">
        Back to latest posts
    </a>

    <header class="mb-6 mt-5">
        <h1 class="break-words text-2xl font-bold">
            Posts by {{ $user->username }}
        </h1>

        <p class="mt-2 text-slate-600">
            {{ $posts->total() }} posts
        </p>
    </header>

    <section aria-labelledby="author-posts-heading">
        <h2 id="author-posts-heading" class="sr-only">
            Published posts
        </h2>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="col-span-full text-slate-600">
                    This author has not published any posts yet.
                </p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    </section>
</x-layout>