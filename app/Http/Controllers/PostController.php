<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Models\Post;
use Illuminate\Http\JsonResponse;

class PostController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(
            Post::with(['user', 'category', 'tags'])
                ->latest()
                ->paginate(10)
        );
    }

    public function store(StorePostRequest $request): JsonResponse
    {
        $post = $request->user()
            ->posts()
            ->create($request->validated());

        return response()->json($post, 201);
    }

    public function show(Post $post): JsonResponse
    {
        $this->authorize('view', $post);

        return response()->json(
            $post->load(['user', 'category', 'comments', 'tags'])
        );
    }

    public function update(
        UpdatePostRequest $request,
        Post $post
    ): JsonResponse {
        $this->authorize('update', $post);

        $post->update($request->validated());

        return response()->json($post);
    }

    public function destroy(Post $post): JsonResponse
    {
        $this->authorize('delete', $post);

        $post->delete();

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}
