<x-layout title="Dashboard">
    <section
        class="rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="dashboard-heading"
    >
        <h1 id="dashboard-heading" class="text-2xl font-bold">
            Welcome, {{ auth()->user()->username }}
        </h1>

        <p class="mt-3 text-slate-600">
            Manage your Photo Journal posts here.
        </p>

        <p class="mt-2 text-slate-600">
            Email: {{ auth()->user()->email }}
        </p>

        <a
            href="{{ route('posts.create') }}"
            class="mt-5 inline-block rounded-lg bg-teal-700 px-5 py-3 font-medium text-white hover:bg-teal-800"
        >
            Create a post
        </a>
    </section>

    <section class="mt-10" aria-labelledby="my-posts-heading">
        <div class="mb-6 flex items-center justify-between gap-4">
            <h2 id="my-posts-heading" class="text-2xl font-bold">
                My posts
            </h2>

            <p class="text-slate-600">
                {{ $posts->total() }}
                {{ $posts->total() === 1 ? 'post' : 'posts' }}
            </p>
        </div>

        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 lg:grid-cols-3">
            @forelse ($posts as $post)
                <x-post-card :post="$post" />
            @empty
                <p class="col-span-full text-slate-600">
                    You have not published any posts yet.
                    Use the Create a post button to get started.
                </p>
            @endforelse
        </div>

        <div class="mt-6">
            {{ $posts->links() }}
        </div>
    </section>
</x-layout>