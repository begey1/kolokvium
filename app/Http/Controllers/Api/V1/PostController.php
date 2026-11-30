<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePostRequest;
use App\Http\Requests\UpdatePostRequest;
use App\Http\Resources\PostResource;
use App\Models\Post;
use App\Services\PostService;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class PostController extends Controller
{
    public function __construct(
        private PostService $postService
    ) {}

    /**
     * Display a list of posts.
     */
    public function index(): AnonymousResourceCollection
    {
        return PostResource::collection(
            $this->postService->getAll(request()->user())
        );
    }

    /**
     * Store a newly created post.
     */
    public function store(StorePostRequest $request): PostResource
    {
        $post = $this->postService->create(
            $request->user(),
            $request->validated()
        );

        return new PostResource($post);
    }

    /**
     * Display the specified post.
     */
    public function show(Post $post): PostResource
    {
        $this->authorize('view', $post);

        return new PostResource(
            $post->load(['user', 'category', 'comments', 'tags'])
        );
    }

    /**
     * Update the specified post.
     */
    public function update(
        UpdatePostRequest $request,
        Post $post
    ): PostResource {
        $this->authorize('update', $post);

        return new PostResource(
            $this->postService->update(
                $post,
                $request->validated()
            )
        );
    }

    /**
     * Remove the specified post.
     */
    public function destroy(Post $post)
    {
        $this->authorize('delete', $post);

        $this->postService->delete($post);

        return response()->json([
            'message' => 'Post deleted successfully',
        ]);
    }
}
