<x-layout title="Delete post">
    <section
        class="mx-auto max-w-2xl rounded-xl border border-slate-200 bg-white p-6"
        aria-labelledby="delete-post-heading"
    >
        <h1 id="delete-post-heading" class="text-2xl font-bold">
            Delete post
        </h1>

        <p class="mt-4 text-slate-700">
            Are you sure you want to delete
            <strong>{{ $post->title }}</strong>?
            This cannot be undone.
        </p>

        <form
            method="POST"
            action="{{ route('posts.destroy', $post) }}"
            class="mt-6 flex flex-wrap items-center gap-4"
        >
            @csrf
            @method('DELETE')

            <button
                type="submit"
                class="rounded-lg bg-red-700 px-5 py-3 font-medium text-white hover:bg-red-800"
            >
                Yes, delete this post
            </button>

            <a
                href="{{ route('posts.show', $post) }}"
                class="text-teal-700 underline"
            >
                Cancel
            </a>
        </form>
    </section>
</x-layout>