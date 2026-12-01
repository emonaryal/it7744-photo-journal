<x-layout title="Administration">
    <section aria-labelledby="admin-heading">
        <h1 id="admin-heading" class="text-3xl font-bold">Administration</h1>
        <p class="mt-3">Manage accounts and published content.</p>

        <div class="mt-6 flex flex-wrap gap-4">
            <a class="button" href="{{ route('admin.users.index') }}">Manage users</a>
            <a class="button" href="{{ route('admin.posts.index') }}">Manage photo posts</a>
        </div>

        <dl class="mt-8 grid grid-cols-1 gap-6 sm:grid-cols-3">
            <div class="panel">
                <dt>Users</dt>
                <dd class="mt-2 text-3xl font-bold">{{ $userCount }}</dd>
            </div>
            <div class="panel">
                <dt>All posts</dt>
                <dd class="mt-2 text-3xl font-bold">{{ $postCount }}</dd>
            </div>
            <div class="panel">
                <dt>Posts with photos</dt>
                <dd class="mt-2 text-3xl font-bold">{{ $photoCount }}</dd>
            </div>
        </dl>
    </section>
</x-layout>