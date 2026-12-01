<x-layout title="Manage users">
    <a class="link" href="{{ route('admin.dashboard') }}">Back to administration</a>

    <h1 class="mt-6 text-3xl font-bold">Manage users</h1>

    <a class="button mt-6" href="{{ route('admin.users.create') }}">Create user</a>

    <div class="panel mt-6 overflow-x-auto">
        <table class="w-full text-left">
            <caption class="mb-4 text-left">
                {{ $users->total() }} registered users
            </caption>
            <thead>
                <tr>
                    <th scope="col" class="p-3">Username</th>
                    <th scope="col" class="p-3">Email</th>
                    <th scope="col" class="p-3">Role</th>
                    <th scope="col" class="p-3">Posts</th>
                    <th scope="col" class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                    <tr class="border-t border-slate-200">
                        <th scope="row" class="p-3">{{ $user->username }}</th>
                        <td class="p-3">{{ $user->email }}</td>
                        <td class="p-3">
                            {{ $user->is_admin ? 'Administrator' : 'Member' }}
                        </td>
                        <td class="p-3">{{ $user->posts_count }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-3">
                                <a class="link" href="{{ route('admin.users.show', $user) }}">View</a>
                                <a class="link" href="{{ route('admin.users.edit', $user) }}">Edit</a>

                                @unless(auth()->id() === $user->id)
                                    <a class="link" href="{{ route('admin.users.confirm-delete', $user) }}">Delete</a>
                                @endunless
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</x-layout>