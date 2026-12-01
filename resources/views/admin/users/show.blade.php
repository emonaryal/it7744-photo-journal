<x-layout :title="'User: '.$user->username">
    <section class="panel">
        <h1 class="text-2xl font-bold">User: {{ $user->username }}</h1>

        <dl class="mt-4 space-y-3">
            <div>
                <dt class="font-bold">Email</dt>
                <dd>{{ $user->email }}</dd>
            </div>
            <div>
                <dt class="font-bold">Role</dt>
                <dd>{{ $user->is_admin ? 'Administrator' : 'Member' }}</dd>
            </div>
            <div>
                <dt class="font-bold">Posts</dt>
                <dd>{{ $user->posts_count }}</dd>
            </div>
        </dl>

        <div class="mt-6 flex flex-wrap gap-4">
            <a class="button" href="{{ route('admin.users.edit', $user) }}">Edit user</a>
            <a class="link" href="{{ route('posts.user', $user) }}">View public posts</a>
            <a class="link" href="{{ route('admin.users.index') }}">Back to users</a>
        </div>
    </section>
</x-layout>