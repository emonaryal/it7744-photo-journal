<x-layout title="Delete post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Delete post</h1>

        <p class="mt-4">
            Are you sure you want to delete
            <strong>{{ $post->title }}</strong>?
            This cannot be undone.
        </p>

        <form
            method="POST"
            action="{{ route('posts.destroy', $post) }}"
            class="mt-6"
            x-data="clientForm"
            @submit="submit($event)"
        >
            @csrf
            @method('DELETE')
            <x-form-errors />

            <button type="submit" class="button button-danger" :disabled="busy">
                Yes, delete this post
            </button>

            <a class="link ml-4" href="{{ route('posts.show', $post) }}">
                Cancel
            </a>
        </form>
    </section>
</x-layout>