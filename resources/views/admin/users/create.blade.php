<x-layout title="Create user">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Create user</h1>
        <x-account-form :action="route('admin.users.store')" />
    </section>
</x-layout>