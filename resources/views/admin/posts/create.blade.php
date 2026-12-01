<x-layout title="Create photo post">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Create photo post</h1>
        <x-photo-form
            :action="route('admin.posts.store')"
            :cancel="route('admin.posts.index')"
        />
    </section>
</x-layout>