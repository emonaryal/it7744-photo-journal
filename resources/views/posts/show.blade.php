<x-layout :title="$post->title">
    <div class="mb-6 flex flex-wrap gap-4">
        <a href="{{ route('home') }}" class="text-teal-700 underline">
            Back to latest posts
        </a>

        <a
            href="{{ route('posts.user', $post->user) }}"
            class="text-teal-700 underline"
        >
            Posts by {{ $post->user->username }}
        </a>
    </div>

    <x-post-card :post="$post" :full="true" />

    @can('update', $post)
        <div class="mt-6">
            <a
                href="{{ route('posts.edit', $post) }}"
                class="inline-block rounded-lg bg-teal-700 px-5 py-3 font-medium text-white hover:bg-teal-800"
            >
                Edit post
            </a>
        </div>
    @endcan
</x-layout>
    @can('delete', $post)
        <div class="mt-4">
            <a
                href="{{ route('posts.confirm-delete', $post) }}"
                class="inline-block rounded-lg border border-red-700 px-5 py-3 font-medium text-red-700 hover:bg-red-50"
            >
                Delete post
            </a>
        </div>
    @endcan