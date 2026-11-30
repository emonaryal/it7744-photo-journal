<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        $posts = Post::query()
            ->with('user:id,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('home', [
            'posts' => $posts,
        ]);
    }

    public function show(Post $post): View
    {
        $post->loadMissing('user:id,username');

        return view('posts.show', [
            'post' => $post,
        ]);
    }
}