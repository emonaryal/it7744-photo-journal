<x-layout title="Delete user">
    <section class="panel mx-auto max-w-2xl">
        <h1 class="text-2xl font-bold">Delete user</h1>

        <p class="mt-4">
            Delete <strong>{{ $user->username }}</strong> and their
            {{ $user->posts_count }} posts and associated photos?
            This cannot be undone.
        </p>

        <form
            method="POST"
            action="{{ route('admin.users.destroy', $user) }}"
            class="mt-6"
            x-data="clientForm"
            @submit="submit($event)"
        >
            @csrf
            @method('DELETE')
            <x-form-errors />

            <button class="button button-danger" type="submit" :disabled="busy">
                Yes, delete this user
            </button>

            <a class="link ml-4" href="{{ route('admin.users.index') }}">Cancel</a>
        </form>
    </section>
</x-layout>