<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->with('user:id,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('home', ['posts' => $posts]);
    }

    public function show(Post $post): View
    {
        $post->loadMissing('user:id,username');

        return view('posts.show', ['post' => $post]);
    }

    public function create(): View
    {
        return view('posts.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'filter' => [
                'required',
                Rule::in(Post::FILTERS),
            ],
        ]);

        $imagePath = $request->file('image')->store('posts', 'public');

        if ($imagePath === false) {
            abort(500, 'The photo could not be stored.');
        }

        $validated['image'] = $imagePath;

        try {
            $post = $request->user()->posts()->create($validated);
        } catch (\Throwable $exception) {
            Storage::disk('public')->delete($imagePath);

            throw $exception;
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your photo post was published successfully.');
    }

    public function edit(Post $post): View
    {
        Gate::authorize('update', $post);

        return view('posts.edit', ['post' => $post]);
    }

        public function update(Request $request, Post $post): RedirectResponse
    {
        Gate::authorize('update', $post);

        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'body' => ['required', 'string', 'max:10000'],
            'image' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
                'dimensions:max_width=6000,max_height=6000',
            ],
            'filter' => [
                'required',
                Rule::in(Post::FILTERS),
            ],
        ]);

        $oldImagePath = $post->image;
        $newImagePath = null;

        unset($validated['image']);

        if ($request->hasFile('image')) {
            $newImagePath = $request->file('image')
                ->store('posts', 'public');

            if ($newImagePath === false) {
                abort(500, 'The replacement photo could not be stored.');
            }

            $validated['image'] = $newImagePath;
        }

        try {
            $post->update($validated);
        } catch (\Throwable $exception) {
            if ($newImagePath !== null) {
                Storage::disk('public')->delete($newImagePath);
            }

            throw $exception;
        }

        if ($newImagePath !== null && $oldImagePath !== null) {
            Storage::disk('public')->delete($oldImagePath);
        }

        return redirect()
            ->route('posts.show', $post)
            ->with('success', 'Your post was updated successfully.');
    }
    public function confirmDelete(Post $post): View
    {
        Gate::authorize('delete', $post);

        return view('posts.delete', ['post' => $post]);
    }

    public function destroy(Post $post): RedirectResponse
    {
        Gate::authorize('delete', $post);

        $imagePath = $post->image;

        $post->delete();

        if ($imagePath !== null) {
            Storage::disk('public')->delete($imagePath);
        }

        return redirect()
            ->route('dashboard')
            ->with('success', 'The post was deleted successfully.');
    }
}