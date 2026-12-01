<x-layout title="Edit user">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="mb-6 text-2xl font-bold">Edit user</h1>
        <x-account-form
            :user="$user"
            :action="route('admin.users.update', $user)"
        />
    </section>
</x-layout>