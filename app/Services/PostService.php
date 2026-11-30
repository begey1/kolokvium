<?php

namespace App\Services;

use App\Models\Post;
use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PostService
{
    public function getAll(?User $user = null): LengthAwarePaginator
    {
        $query = Post::with(['user', 'category', 'tags'])
            ->latest();

        if (! $user || ! $user->isAdmin()) {
            $query->where(function ($builder) use ($user) {
                $builder->where('status', 'published');

                if ($user) {
                    $builder->orWhere('user_id', $user->id);
                }
            });
        }

        return $query->paginate(10);
    }

    public function create(User $user, array $data): Post
    {
        return $user->posts()->create($data);
    }

    public function update(Post $post, array $data): Post
    {
        $post->update($data);

        return $post->fresh(['user', 'category', 'tags']);
    }

    public function delete(Post $post): void
    {
        $post->delete();
    }
}
