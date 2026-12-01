<x-layout title="Manage photo posts">
    <a class="link" href="{{ route('admin.dashboard') }}">Back to administration</a>

    <h1 class="mt-6 text-3xl font-bold">Manage photo posts</h1>

    <a class="button mt-6" href="{{ route('admin.posts.create') }}">Create photo post</a>

    <div class="panel mt-6 overflow-x-auto">
        <table class="w-full text-left">
            <caption class="mb-4 text-left">
                {{ $posts->total() }} posts, including earlier text-only lab records
            </caption>
            <thead>
                <tr>
                    <th scope="col" class="p-3">Title</th>
                    <th scope="col" class="p-3">Author</th>
                    <th scope="col" class="p-3">Photo</th>
                    <th scope="col" class="p-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($posts as $post)
                    <tr class="border-t border-slate-200">
                        <th scope="row" class="p-3">{{ $post->title }}</th>
                        <td class="p-3">{{ $post->user->username }}</td>
                        <td class="p-3">{{ $post->image ? 'Yes' : 'No' }}</td>
                        <td class="p-3">
                            <div class="flex flex-wrap gap-3">
                                <a class="link" href="{{ route('posts.show', $post) }}">View</a>
                                <a class="link" href="{{ route('admin.posts.edit', $post) }}">Edit</a>
                                <a class="link" href="{{ route('admin.posts.confirm-delete', $post) }}">Delete</a>
                            </div>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $posts->links() }}</div>
</x-layout>