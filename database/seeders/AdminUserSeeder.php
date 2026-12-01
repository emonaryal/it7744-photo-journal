<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use RuntimeException;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::query()->firstOrNew([
            'username' => 'admin',
        ]);

        if ($admin->exists) {
            if (! $admin->is_admin) {
                throw new RuntimeException(
                    'The username admin already belongs to a regular user.'
                );
            }

            $this->command?->info('The administrator account already exists.');

            return;
        }

        $admin->name = 'Administrator';
        $admin->email = 'admin@photojournal.test';
        $admin->password = 'admin';
        $admin->is_admin = true;
        $admin->email_verified_at = now();
        $admin->save();

        $this->command?->info('The administrator account was created.');
    }
}