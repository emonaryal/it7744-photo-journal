<?php

namespace Database\Seeders;

use App\Models\Post;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class BrowserTestSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment('testing')) {
            throw new RuntimeException('Browser fixtures require testing mode.');
        }

        $this->call(AdminUserSeeder::class);

        foreach ([
            'browser_owner',
            'browser_other',
            'browser_empty',
        ] as $name) {
            $user = User::factory()->create([
                'username' => $name,
                'email' => $name.'@example.test',
                'password' => 'TestPass123!',
            ]);

            if ($name === 'browser_empty') {
                continue;
            }

            for ($number = 1; $number <= 8; $number++) {
                $path = 'posts/'.$name.'-'.$number.'.png';

                Storage::disk('public')->put(
                    $path,
                    file_get_contents(base_path('tests/fixtures/photo.png'))
                );

                Post::factory()->for($user)->create([
                    'title' => $name.' photo '.$number,
                    'body' => 'A local test photo and story.',
                    'image' => $path,
                ]);
            }
        }
    }
}