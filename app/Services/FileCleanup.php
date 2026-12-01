<?php

namespace App\Services;

use App\Models\Post;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

final class FileCleanup
{
    public static function retire(?string $path): void
    {
        if (! $path) {
            return;
        }

        DB::table('pending_file_deletions')->insertOrIgnore([
            'path' => $path,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }

    public static function run(): int
    {
        $removed = 0;

        foreach (
            DB::table('pending_file_deletions')->orderBy('id')->get()
            as $item
        ) {
            if (Post::where('image', $item->path)->exists()) {
                continue;
            }

            try {
                if (! preg_match(
                    '~\A(?:posts|samples)/[a-zA-Z0-9_.-]+\z~',
                    $item->path
                )) {
                    throw new RuntimeException('Unexpected image path.');
                }

                $disk = Storage::disk('public');

                if (
                    $disk->exists($item->path)
                    && ! $disk->delete($item->path)
                ) {
                    throw new RuntimeException('File deletion failed.');
                }

                DB::table('pending_file_deletions')
                    ->where('id', $item->id)
                    ->delete();

                $removed++;
            } catch (Throwable $exception) {
                Log::warning('Photo cleanup remains queued.', [
                    'cleanup_id' => $item->id,
                    'error' => $exception->getMessage(),
                ]);
            }
        }

        return $removed;
    }
}