<?php

namespace App\Repositories\Post;

use App\Contracts\Post\PostRepositoryInterface;
use App\Models\Post\Post;
use Illuminate\Database\Eloquent\Collection;

class PostRepository implements PostRepositoryInterface
{
    public function all(): Collection
    {
        return Post::all();
    }

    public function find(int $id): ?Post
    {
        return Post::query()->find($id);
    }

    public function create(array $data): Post
    {
        return Post::query()->create($data);
    }

    public function update(Post $post, array $data): bool
    {
        return $post->update($data);
    }

    public function delete(Post $post): bool
    {
        return $post->delete();
    }

    public function getByUserId(int $userId): Collection
    {
        return Post::query()->where('user_id', $userId)->get();
    }
}
