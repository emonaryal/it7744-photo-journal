<x-layout title="Delete post">
    <section
        class="panel mx-auto max-w-2xl"
        x-data="clientForm(@js(route('api.posts.destroy', $post)))"
    >
        <h1
            class="text-2xl font-bold"
            x-text="deleted ? 'Post deleted' : 'Delete post'"
        >
            Delete post
        </h1>

        <p class="mt-4" x-show="!deleted">
            Are you sure you want to delete
            <strong>{{ $post->title }}</strong>?
            This cannot be undone.
        </p>

        <form
            method="POST"
            action="{{ route('posts.destroy', $post) }}"
            class="mt-6"
            x-show="!deleted"
            @submit.prevent="deletePost()"
        >
            @csrf
            @method('DELETE')

            <x-form-errors />

            <button
                type="submit"
                class="button button-danger"
                :disabled="busy || deleted"
                x-text="busy ? 'Deleting…' : 'Yes, delete this post'"
            >
                Yes, delete this post
            </button>

            <a
                class="link ml-4"
                href="{{ route('posts.show', $post) }}"
            >
                Cancel
            </a>
        </form>

        <div class="mt-4" x-cloak x-show="deleted">
            <p role="status" x-text="message"></p>

            <a
                class="link mt-4 inline-block"
                href="{{ route('dashboard') }}"
            >
                Back to dashboard
            </a>
        </div>

        <template x-if="deleted">
            <div>
                <x-gallery
                    :endpoint="route('api.posts.mine')"
                    heading="My Images"
                    :private="true"
                />
            </div>
        </template>
    </section>
</x-layout>