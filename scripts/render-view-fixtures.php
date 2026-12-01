<?php

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Console\Kernel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ViewErrorBag;

$root = dirname(__DIR__);

foreach ([
    'APP_ENV' => 'testing',
    'APP_KEY' => 'base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA=',
    'APP_URL' => 'http://localhost:3000',
    'DB_CONNECTION' => 'sqlite',
    'DB_DATABASE' => ':memory:',
    'DB_URL' => '',
    'APP_CONFIG_CACHE' =>
        $root.'/storage/framework/testing/view-config.php',
    'SESSION_DRIVER' => 'array',
    'CACHE_STORE' => 'array',
    'QUEUE_CONNECTION' => 'sync',
    'BCRYPT_ROUNDS' => '4',
    'PHOTO_STORAGE_PATH' =>
        $root.'/storage/framework/testing/view-images',
] as $key => $value) {
    putenv($key.'='.$value);
    $_ENV[$key] = $_SERVER[$key] = $value;
}

require __DIR__.'/make-test-images.php';
require $root.'/vendor/autoload.php';

$app = require $root.'/bootstrap/app.php';
$app->make(Kernel::class)->bootstrap();

Artisan::call('migrate', ['--force' => true]);
Artisan::call('db:seed', [
    '--class' => 'BrowserTestSeeder',
    '--force' => true,
]);

$request = Request::create('http://localhost:3000/');
$request->setLaravelSession(app('session.store'));
$app->instance('request', $request);

session()->start();
View::share('errors', new ViewErrorBag);

$admin = User::where('username', 'admin')->firstOrFail();
$owner = User::where('username', 'browser_owner')->firstOrFail();
$post = $owner->posts()->with('user')->firstOrFail();
$all = Post::with('user')->paginate(6);

$views = [
    'home' => ['posts' => $all],
    'auth.login' => [],
    'auth.register' => [],
    'users.dashboard' => [
        'posts' => $owner->posts()->with('user')->paginate(6),
    ],
    'users.posts' => [
        'user' => $owner,
        'posts' => $owner->posts()->with('user')->paginate(6),
    ],
    'users.profile' => ['user' => $owner],
    'posts.create' => [],
    'posts.show' => ['post' => $post],
    'posts.edit' => ['post' => $post],
    'posts.delete' => ['post' => $post],
    'admin.dashboard' => [
        'userCount' => 4,
        'postCount' => 16,
        'photoCount' => 16,
    ],
    'admin.users.index' => [
        'users' => User::withCount('posts')->paginate(10),
    ],
    'admin.users.create' => [],
    'admin.users.edit' => ['user' => $owner],
    'admin.users.show' => ['user' => $owner->loadCount('posts')],
    'admin.users.delete' => ['user' => $owner->loadCount('posts')],
    'admin.posts.index' => ['posts' => $all],
    'admin.posts.create' => [],
    'admin.posts.edit' => ['post' => $post],
    'admin.posts.delete' => ['post' => $post],
];

$directory = $root.'/tests/fixtures/views';

if (! is_dir($directory)) {
    mkdir($directory, 0777, true);
}

foreach ($views as $name => $data) {
    Auth::logout();

    if (! str_starts_with($name, 'auth.')) {
        Auth::login(
            str_starts_with($name, 'admin.') ? $admin : $owner
        );
    }

    file_put_contents(
        $directory.'/'.$name.'.html',
        view($name, $data)->render()
    );
}

echo count($views)." real Blade views rendered for DOM tests.\n";