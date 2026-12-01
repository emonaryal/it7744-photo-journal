<x-layout title="Delete photo post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Delete photo post</h1>

        <p class="mt-4">
            Delete <strong>{{ $post->title }}</strong> and its photo?
            This cannot be undone.
        </p>

        <form
            method="POST"
            action="{{ route('admin.posts.destroy', $post) }}"
            class="mt-6"
            x-data="clientForm"
            @submit="submit($event)"
        >
            @csrf
            @method('DELETE')
            <x-form-errors />

            <button class="button button-danger" type="submit" :disabled="busy">
                Yes, delete this photo post
            </button>

            <a class="link ml-4" href="{{ route('admin.posts.index') }}">Cancel</a>
        </form>
    </section>
</x-layout>