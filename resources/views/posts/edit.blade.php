<x-layout title="Edit post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit post</h1>

        <x-photo-form
            :post="$post"
            :action="route('posts.update', $post)"
            :cancel="route('posts.show', $post)"
        />
    </section>
</x-layout>