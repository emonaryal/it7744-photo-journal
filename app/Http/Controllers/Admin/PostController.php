<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\SavePostRequest;
use App\Models\Post;
use App\Services\PhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('user:id,username')
            ->latest('id')
            ->paginate(10);

        return view('admin.posts.index', compact('posts'));
    }

    public function create(): View
    {
        return view('admin.posts.create');
    }

    public function store(
        SavePostRequest $request,
        PhotoService $photos
    ): RedirectResponse {
        $photos->create(
            $request->user(),
            $request->validated()
        );

        return to_route('admin.posts.index')
            ->with('success', 'The photo post was created successfully.');
    }

    public function edit(Post $post): View
    {
        return view('admin.posts.edit', compact('post'));
    }

    public function update(
        SavePostRequest $request,
        Post $post,
        PhotoService $photos
    ): RedirectResponse {
        $photos->update($post, $request->validated());

        return to_route('admin.posts.index')
            ->with('success', 'The photo post was updated successfully.');
    }

    public function confirmDelete(Post $post): View
    {
        return view('admin.posts.delete', compact('post'));
    }

    public function destroy(
        Post $post,
        PhotoService $photos
    ): RedirectResponse {
        $photos->delete($post);

        return to_route('admin.posts.index')
            ->with('success', 'The photo post was deleted successfully.');
    }
}