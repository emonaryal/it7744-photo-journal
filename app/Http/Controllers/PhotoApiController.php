<?php

namespace App\Http\Controllers;

use App\Http\Requests\SavePostRequest;
use App\Models\Post;
use App\Models\User;
use App\Services\PhotoService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class PhotoApiController extends Controller
{
    public function session(Request $request): JsonResponse
    {
        return response()->json([
            'user' => $request->user()?->only(
                'id', 'username', 'email', 'is_admin'
            ),
        ]);
    }

    public function token(Request $request): JsonResponse
    {
        $user = $request->user();

        $user->tokens()->where('expires_at', '<=', now())->delete();

        $user->tokens()
            ->latest('id')
            ->skip(19)
            ->take(1000)
            ->get()
            ->each
            ->delete();

        $token = $user->createToken(
            'photo-browser',
            ['photos:read', 'photos:write'],
            now()->addHours(2)
        );

        return response()->json([
            'token' => $token->plainTextToken,
        ]);
    }

    public function index(Request $request): JsonResponse
    {
        return $this->listing($request);
    }

    public function author(Request $request, User $user): JsonResponse
    {
        return $this->listing($request, $user);
    }

    public function mine(Request $request): JsonResponse
    {
        return $this->listing($request, $request->user());
    }

    public function show(Post $post): JsonResponse
    {
        abort_if($post->image === null, 404);

        return response()->json([
            'data' => $this->serialize($post->load('user:id,username')),
        ]);
    }

    public function store(
        SavePostRequest $request,
        PhotoService $photos
    ): JsonResponse {
        $post = $photos->create(
            $request->user(),
            $request->validated()
        );

        return response()->json([
            'data' => $this->serialize($post->load('user:id,username')),
        ], 201);
    }

    public function update(
        SavePostRequest $request,
        Post $post,
        PhotoService $photos
    ): JsonResponse {
        $post = $photos->update($post, $request->validated());

        return response()->json([
            'data' => $this->serialize($post->load('user:id,username')),
        ]);
    }

    public function destroy(
        Post $post,
        PhotoService $photos
    ): JsonResponse {
        Gate::authorize('delete', $post);
        $photos->delete($post);

        return response()->json([
            'message' => 'The post was deleted successfully.',
        ]);
    }

    private function listing(
        Request $request,
        ?User $owner = null
    ): JsonResponse {
        $input = $request->validate([
            'page' => ['sometimes', 'integer', 'min:1', 'max:100000'],
            'filter' => ['sometimes', Rule::in(Post::FILTERS)],
        ]);

        $query = Post::with('user:id,username')->whereNotNull('image');

        if ($owner) {
            $query->where('user_id', $owner->id);
        }

        if (isset($input['filter'])) {
            $query->where('filter', $input['filter']);
        }

        $page = $query
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->paginate(6);

        return response()->json([
            'data' => $page->getCollection()->map(
                fn (Post $post) => $this->serialize($post)
            ),
            'meta' => [
                'current_page' => $page->currentPage(),
                'last_page' => $page->lastPage(),
                'total' => $page->total(),
            ],
        ]);
    }

    private function serialize(Post $post): array
    {
        return [
            'id' => $post->id,
            'title' => $post->title,
            'body' => $post->body,
            'image_url' => $post->image
                ? Storage::disk('public')->url($post->image)
                : null,
            'filter' => $post->filter,
            'created_at' => $post->created_at->toIso8601String(),
            'user' => $post->user->only('id', 'username'),
            'show_url' => route('posts.show', $post),
            'author_url' => route('posts.user', $post->user),
            'edit_url' => route('posts.edit', $post),
            'delete_url' => route('posts.confirm-delete', $post),
        ];
    }
}