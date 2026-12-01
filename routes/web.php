<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\Admin\UserController as AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PhotoApiController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\ProfileController;
use App\Http\Middleware\EnsureUserIsAdmin;
use App\Http\Middleware\RequirePhotoToken;
use Illuminate\Support\Facades\Route;

Route::get('/', [PostController::class, 'index'])
    ->name('home');

Route::get('/users/{user}/posts', [
    DashboardController::class,
    'userPosts',
])->whereNumber('user')->name('posts.user');

Route::middleware('guest')->group(function () {
    Route::view('/register', 'auth.register')
        ->name('register');

    Route::post('/register', [
        AuthController::class,
        'register',
    ])->middleware('throttle:10,1')->name('register.store');

    Route::view('/login', 'auth.login')
        ->name('login');

    Route::post('/login', [
        AuthController::class,
        'login',
    ])->middleware('throttle:30,1')->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [
        DashboardController::class,
        'index',
    ])->name('dashboard');

    Route::get('/profile', [
        ProfileController::class,
        'edit',
    ])->name('profile.edit');

    Route::patch('/profile', [
        ProfileController::class,
        'update',
    ])->name('profile.update');

    Route::get('/posts/create', [
        PostController::class,
        'create',
    ])->name('posts.create');

    Route::post('/posts', [
        PostController::class,
        'store',
    ])->middleware('throttle:20,1')->name('posts.store');

    Route::get('/posts/{post}/edit', [
        PostController::class,
        'edit',
    ])->whereNumber('post')->name('posts.edit');

    Route::patch('/posts/{post}', [
        PostController::class,
        'update',
    ])->whereNumber('post')->name('posts.update');

    Route::get('/posts/{post}/delete', [
        PostController::class,
        'confirmDelete',
    ])->whereNumber('post')->name('posts.confirm-delete');

    Route::delete('/posts/{post}', [
        PostController::class,
        'destroy',
    ])->whereNumber('post')->name('posts.destroy');

    Route::post('/logout', [
        AuthController::class,
        'logout',
    ])->name('logout');
});

Route::get('/posts/{post}', [
    PostController::class,
    'show',
])->whereNumber('post')->name('posts.show');

Route::middleware(['auth', EnsureUserIsAdmin::class])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('/', [
            AdminDashboardController::class,
            'index',
        ])->name('dashboard');

        Route::get('/users/{user}/delete', [
            AdminUserController::class,
            'confirmDelete',
        ])->whereNumber('user')->name('users.confirm-delete');

        Route::resource('users', AdminUserController::class)
            ->whereNumber('user');

        Route::get('/posts/{post}/delete', [
            AdminPostController::class,
            'confirmDelete',
        ])->whereNumber('post')->name('posts.confirm-delete');

        Route::resource('posts', AdminPostController::class)
            ->except('show')
            ->whereNumber('post');
    });

// JSON endpoints retain web session and CSRF protection.
Route::prefix('api')->name('api.')->group(function () {
    Route::get('/session', [
        PhotoApiController::class,
        'session',
    ])->name('session');

    Route::get('/posts', [
        PhotoApiController::class,
        'index',
    ])->name('posts.index');

    Route::get('/users/{user}/posts', [
        PhotoApiController::class,
        'author',
    ])->whereNumber('user')->name('posts.author');

    Route::get('/posts/{post}', [
        PhotoApiController::class,
        'show',
    ])->whereNumber('post')->name('posts.show');

    Route::post('/token', [
        PhotoApiController::class,
        'token',
    ])->middleware(['auth', 'throttle:30,1'])->name('token');

    Route::middleware([
        'auth',
        RequirePhotoToken::class,
    ])->group(function () {
        Route::get('/me/posts', [
            PhotoApiController::class,
            'mine',
        ])->name('posts.mine');

        Route::post('/posts', [
            PhotoApiController::class,
            'store',
        ])->middleware('throttle:20,1')->name('posts.store');

        Route::patch('/posts/{post}', [
            PhotoApiController::class,
            'update',
        ])->whereNumber('post')->name('posts.update');

        Route::delete('/posts/{post}', [
            PhotoApiController::class,
            'destroy',
        ])->whereNumber('post')->name('posts.destroy');
    });
});