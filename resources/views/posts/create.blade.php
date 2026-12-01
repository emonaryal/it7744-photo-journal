<x-layout title="Create a post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Create a post</h1>

        <x-photo-form
            :action="route('posts.store')"
            :async="true"
            :cancel="route('dashboard')"
        />
    </section>

    <x-gallery
        :endpoint="route('api.posts.mine')"
        heading="My Images"
        :private="true"
    />
</x-layout>