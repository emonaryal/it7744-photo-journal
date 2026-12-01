<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

final class AccountService
{
    public function update(User $actor, User $target, array $data): void
    {
        DB::transaction(function () use ($actor, $target, $data) {
            $admins = User::where('is_admin', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $user = User::whereKey($target->id)
                ->lockForUpdate()
                ->firstOrFail();

            $isAdmin = (bool) $data['is_admin'];

            if (
                ! $isAdmin
                && $user->is_admin
                && ($admins->count() <= 1 || $actor->is($user))
            ) {
                throw ValidationException::withMessages([
                    'is_admin' =>
                        'Keep your own administrator role and at least one administrator.',
                ]);
            }

            $sensitiveChange = $user->is_admin !== $isAdmin
                || ! empty($data['password']);

            $user->fill([
                'name' => $data['username'],
                'username' => $data['username'],
                'email' => $data['email'],
            ]);

            if ($user->isDirty('email')) {
                $user->email_verified_at = null;
            }

            $user->is_admin = $isAdmin;

            if (! empty($data['password'])) {
                $user->password = $data['password'];
            }

            if ($sensitiveChange) {
                $user->remember_token = Str::random(60);
                $user->tokens()->delete();

                $sessions = DB::table('sessions')
                    ->where('user_id', $user->id);

                if ($actor->is($user) && request()->hasSession()) {
                    $sessions->where(
                        'id',
                        '!=',
                        request()->session()->getId()
                    );
                }

                $sessions->delete();
            }

            $user->save();
        });
    }

    public function delete(User $actor, User $target): void
    {
        DB::transaction(function () use ($actor, $target) {
            $admins = User::where('is_admin', true)
                ->orderBy('id')
                ->lockForUpdate()
                ->get();

            $user = User::whereKey($target->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (
                $actor->is($user)
                || ($user->is_admin && $admins->count() <= 1)
            ) {
                throw ValidationException::withMessages([
                    'account' =>
                        'You cannot delete your own account or the last administrator.',
                ]);
            }

            foreach ($user->posts()->get() as $post) {
                FileCleanup::retire($post->image);
            }

            $user->tokens()->delete();

            DB::table('sessions')
                ->where('user_id', $user->id)
                ->delete();

            $user->delete();
        });

        FileCleanup::run();
    }
}