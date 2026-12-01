<x-layout :title="$post->title">
    <div class="mb-6 flex flex-wrap gap-4">
        <a class="link" href="{{ route('home') }}">Back to latest posts</a>
        <a class="link" href="{{ route('posts.user', $post->user) }}">
            Posts by {{ $post->user->username }}
        </a>
    </div>

    <x-post-card :post="$post" :full="true" />

    <div class="mt-6 flex flex-wrap gap-4">
        @can('update', $post)
            <a class="button" href="{{ route('posts.edit', $post) }}">Edit post</a>
        @endcan

        @can('delete', $post)
            <a
                class="button button-danger"
                href="{{ route('posts.confirm-delete', $post) }}"
            >
                Delete post
            </a>
        @endcan
    </div>
</x-layout>