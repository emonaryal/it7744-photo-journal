<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        return view('users.dashboard');
    }

    public function userPosts(User $user): View
    {
        $posts = $user->posts()
            ->with('user:id,username')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6);

        return view('users.posts', [
            'user' => $user,
            'posts' => $posts,
        ]);
    }
}