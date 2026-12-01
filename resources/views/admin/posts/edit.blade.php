<x-layout title="Edit photo post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit photo post</h1>
        <x-photo-form
            :post="$post"
            :action="route('admin.posts.update', $post)"
            :cancel="route('admin.posts.index')"
        />
    </section>
</x-layout>