<?php

namespace Tests\Feature;

use App\Models\Post;
use App\Models\User;
use App\Services\PhotoService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class PhotoJournalTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Storage::fake('public');
    }

    private function member(bool $admin = false): User
    {
        $user = User::factory()->create();
        $user->is_admin = $admin;
        $user->save();

        return $user;
    }

    private function data(array $changes = []): array
    {
        return array_replace([
            'title' => 'Test photo',
            'body' => 'A test description',
            'filter' => 'none',
            'image' => UploadedFile::fake()->image('photo.png'),
            'submission_key' => (string) Str::uuid(),
        ], $changes);
    }

    private function headers(User $user): array
    {
        $token = $user->createToken(
            'test',
            ['photos:read', 'photos:write'],
            now()->addHour()
        );

        return [
            'Authorization' => 'Bearer '.$token->plainTextToken,
        ];
    }

    public function test_registration_hashes_password_and_blocks_role_changes(): void
    {
        $data = [
            'username' => 'new_member',
            'email' => 'new@example.com',
            'password' => 'TestPass123!',
            'password_confirmation' => 'TestPass123!',
        ];

        $this->post('/register', $data)->assertRedirect('/login');

        $user = User::where('username', 'new_member')->firstOrFail();

        $this->assertTrue(Hash::check('TestPass123!', $user->password));
        $this->assertFalse($user->is_admin);

        $this->post('/register', $data)
            ->assertSessionHasErrors(['username', 'email']);

        $this->post('/register', array_replace($data, [
            'username' => 'second_member',
            'email' => 'second@example.com',
            'is_admin' => 1,
        ]))->assertSessionHasErrors('is_admin');
    }

    public function test_owner_is_assigned_by_server(): void
    {
        $user = $this->member();
        $other = $this->member();

        $this->actingAs($user)->post('/posts', $this->data([
            'user_id' => $other->id,
        ]))->assertSessionHasErrors('user_id');

        $this->post('/posts', $this->data([
            'title' => ' <b>Clean title</b> ',
        ]))->assertRedirect();

        $post = Post::firstOrFail();

        $this->assertSame($user->id, $post->user_id);
        $this->assertSame('Clean title', $post->title);
    }

    public function test_invalid_uploads_and_filters_are_rejected(): void
    {
        $this->actingAs($this->member());

        foreach ([
            UploadedFile::fake()->create('bad.php', 1, 'application/x-php'),
            UploadedFile::fake()->image('large.png')->size(2049),
            UploadedFile::fake()->image('wide.png', 6001, 1),
        ] as $file) {
            $this->post('/posts', $this->data([
                'image' => $file,
            ]))->assertSessionHasErrors('image');
        }

        $this->post('/posts', $this->data([
            'filter' => 'bad-css',
        ]))->assertSessionHasErrors('filter');

        $this->assertDatabaseCount('posts', 0);
    }

    public function test_other_members_cannot_modify_posts_or_open_admin(): void
    {
        $owner = $this->member();
        $other = $this->member();

        $post = Post::factory()->for($owner)->create();

        $this->actingAs($other)
            ->get('/posts/'.$post->id.'/edit')
            ->assertForbidden();

        $this->patch('/posts/'.$post->id, [
            'title' => 'Stolen',
            'body' => 'No',
            'filter' => 'none',
        ])->assertForbidden();

        $this->delete('/posts/'.$post->id)->assertForbidden();
        $this->get('/admin')->assertForbidden();
        $this->post('/admin/users', [])->assertForbidden();
    }

    public function test_bearer_is_required_and_wrong_or_expired_tokens_fail(): void
    {
        $user = $this->member();
        $other = $this->member();

        $this->actingAs($user)
            ->postJson('/api/posts', $this->data())
            ->assertUnauthorized();

        $this->postJson('/api/posts', $this->data(), [
            'Authorization' => 'Bearer bogus',
        ])->assertUnauthorized();

        $this->postJson(
            '/api/posts',
            $this->data(),
            $this->headers($other)
        )->assertUnauthorized();

        $expired = $user->createToken(
            'expired',
            ['photos:write'],
            now()->subMinute()
        )->plainTextToken;

        $this->postJson('/api/posts', $this->data(), [
            'Authorization' => 'Bearer '.$expired,
        ])->assertUnauthorized();
    }

    public function test_retries_are_idempotent(): void
    {
        $user = $this->member();
        $data = $this->data();
        $headers = $this->headers($user);

        $first = $this->actingAs($user)
            ->postJson('/api/posts', $data, $headers)
            ->assertCreated()
            ->json('data.id');

        $second = $this->postJson('/api/posts', $data, $headers)
            ->assertCreated()
            ->json('data.id');

        $this->assertSame($first, $second);
        $this->assertDatabaseCount('posts', 1);

        $data['title'] = 'Changed';

        $this->postJson('/api/posts', $data, $headers)
            ->assertConflict();
    }

    public function test_replacement_and_deletion_clean_files(): void
    {
        $user = $this->member();

        $post = app(PhotoService::class)->create(
            $user,
            $this->data()
        );

        $oldPath = $post->image;

        $this->actingAs($user)->patch('/posts/'.$post->id, [
            'title' => 'Edited',
            'body' => 'Edited story',
            'filter' => 'sepia',
            'image' => UploadedFile::fake()->image('replacement.png'),
        ])->assertRedirect();

        $post->refresh();

        Storage::disk('public')->assertMissing($oldPath);
        Storage::disk('public')->assertExists($post->image);

        $newPath = $post->image;

        $this->delete('/posts/'.$post->id)->assertRedirect();

        Storage::disk('public')->assertMissing($newPath);
        $this->assertModelMissing($post);
    }

    public function test_admin_crud_and_self_protection(): void
    {
        $admin = $this->member(true);

        $this->actingAs($admin)->post('/admin/users', [
            'username' => 'created_user',
            'email' => 'created@example.com',
            'password' => 'TestPass123!',
            'password_confirmation' => 'TestPass123!',
            'is_admin' => 0,
        ])->assertRedirect('/admin/users');

        $created = User::where('username', 'created_user')->firstOrFail();

        $this->patch('/admin/users/'.$created->id, [
            'username' => 'edited_user',
            'email' => 'edited@example.com',
            'is_admin' => 0,
        ])->assertRedirect();

        $this->delete('/admin/users/'.$created->id)->assertRedirect();
        $this->assertModelMissing($created);

        $this->delete('/admin/users/'.$admin->id)
            ->assertSessionHasErrors('account');

        $this->patch('/admin/users/'.$admin->id, [
            'username' => $admin->username,
            'email' => $admin->email,
            'is_admin' => 0,
        ])->assertSessionHasErrors('is_admin');
    }

    public function test_profile_cannot_escalate_role(): void
    {
        $user = $this->member();

        $this->actingAs($user)->patch('/profile', [
            'username' => 'new_name',
            'email' => 'new@example.com',
            'is_admin' => 1,
        ])->assertSessionHasErrors('is_admin');

        $this->patch('/profile', [
            'username' => 'new_name',
            'email' => 'new@example.com',
        ])->assertRedirect('/profile');

        $this->assertSame('new_name', $user->fresh()->username);
    }
}