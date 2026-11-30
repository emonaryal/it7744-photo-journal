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
</x-layout>