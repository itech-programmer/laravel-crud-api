<?php

namespace App\Contracts\Post;

use App\Models\Post\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Post;

    public function create(array $data): Post;

    public function update(Post $post, array $data): bool;

    public function delete(Post $post): bool;

    public function getByUserId(int $userId): Collection;
}
