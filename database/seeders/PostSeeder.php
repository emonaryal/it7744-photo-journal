<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $authors = [
            [
                'name' => 'Demo Author One',
                'username' => 'demo_author_one',
                'email' => 'author.one@example.com',
            ],
            [
                'name' => 'Demo Author Two',
                'username' => 'demo_author_two',
                'email' => 'author.two@example.com',
            ],
        ];

        foreach ($authors as $authorDetails) {
            $author = User::where(
                'username',
                $authorDetails['username']
            )->first();

            if (! $author) {
                $author = User::factory()->create($authorDetails);
            }

            for ($number = 1; $number <= 8; $number++) {
                $title = sprintf(
                    'Sample post %02d by %s',
                    $number,
                    $author->username
                );

                // Avoid adding the same sample again on another seed run.
                if ($author->posts()->where('title', $title)->exists()) {
                    continue;
                }

                Post::factory()
                    ->for($author)
                    ->create(['title' => $title]);
            }
        }

        $this->command?->info('Demo authors and sample posts are ready.');
    }
}