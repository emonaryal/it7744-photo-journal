<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Throwable;

final class PhotoService
{
    public function create(User $owner, array $input): Post
    {
        $image = $input['image'];

        $fingerprint = hash('sha256', json_encode([
            $input['title'],
            $input['body'],
            $input['filter'],
            hash_file('sha256', $image->getRealPath()),
        ], JSON_THROW_ON_ERROR));

        $newPath = null;

        try {
            return DB::transaction(function () use (
                $owner,
                $input,
                $image,
                $fingerprint,
                &$newPath
            ) {
                User::whereKey($owner->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $existing = $owner->posts()
                    ->where('submission_key', $input['submission_key'])
                    ->first();

                if ($existing) {
                    abort_unless(
                        hash_equals($existing->submission_hash, $fingerprint),
                        409,
                        'This submission key was already used for different content.'
                    );

                    return $existing;
                }

                $newPath = $this->store($image);

                $post = new Post;
                $post->fill([
                    'title' => $input['title'],
                    'body' => $input['body'],
                    'image' => $newPath,
                    'filter' => $input['filter'],
                ]);

                $post->submission_key = $input['submission_key'];
                $post->submission_hash = $fingerprint;

                $owner->posts()->save($post);

                return $post;
            });
        } catch (Throwable $exception) {
            if ($newPath) {
                FileCleanup::retire($newPath);
                FileCleanup::run();
            }

            throw $exception;
        }
    }

    public function update(Post $post, array $input): Post
    {
        $newPath = isset($input['image'])
            ? $this->store($input['image'])
            : null;

        try {
            $post = DB::transaction(function () use ($post, $input, $newPath) {
                $current = Post::whereKey($post->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($newPath) {
                    FileCleanup::retire($current->image);
                }

                $current->fill([
                    'title' => $input['title'],
                    'body' => $input['body'],
                    'filter' => $input['filter'],
                ]);

                if ($newPath) {
                    $current->image = $newPath;
                }

                $current->save();

                return $current;
            });
        } catch (Throwable $exception) {
            if ($newPath) {
                FileCleanup::retire($newPath);
                FileCleanup::run();
            }

            throw $exception;
        }

        FileCleanup::run();

        return $post;
    }

    public function delete(Post $post): void
    {
        DB::transaction(function () use ($post) {
            $current = Post::whereKey($post->id)
                ->lockForUpdate()
                ->firstOrFail();

            FileCleanup::retire($current->image);
            $current->delete();
        });

        FileCleanup::run();
    }

    private function store(UploadedFile $image): string
    {
        $path = $image->store('posts', 'public');

        if ($path === false) {
            throw new RuntimeException('The image could not be stored.');
        }

        return $path;
    }
}