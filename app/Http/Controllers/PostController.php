<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePostRequest;
use App\Models\Post;
use App\Services\PhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::with('user:id,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('home', compact('posts'));
    }

    public function show(Post $post): View
    {
        $post->loadMissing('user:id,username');

        return view('posts.show', compact('post'));
    }

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(
        SavePostRequest $request,
        PhotoService $photos
    ): RedirectResponse {
        $post = $photos->create(
            $request->user(),
            $request->validated()
        );

        return to_route('posts.show', $post)->with(
            'success',
            'Your photo post was published successfully.'
        );
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', compact('post'));
    }

    public function update(
        SavePostRequest $request,
        Post $post,
        PhotoService $photos
    ): RedirectResponse {
        $photos->update($post, $request->validated());

        return to_route('posts.show', $post)->with(
            'success',
            'Your post was updated successfully.'
        );
    }

    public function confirmDelete(Post $post): View
    {
        Gate::authorize('delete', $post);

        return view('posts.delete', compact('post'));
    }

    public function destroy(
        Post $post,
        PhotoService $photos
    ): RedirectResponse {
        Gate::authorize('delete', $post);

        $photos->delete($post);

        return to_route('dashboard')->with(
            'success',
            'The post was deleted successfully.'
        );
    }
}