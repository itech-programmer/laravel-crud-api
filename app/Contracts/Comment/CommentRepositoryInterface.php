<?php

namespace App\Contracts\Comment;

use App\Models\Comment\Comment;
use Illuminate\Database\Eloquent\Collection;

interface CommentRepositoryInterface
{
    public function all(): Collection;

    public function find(int $id): ?Comment;

    public function create(array $data): Comment;

    public function update(Comment $comment, array $data): bool;

    public function delete(Comment $comment): bool;

    public function getByUserId(int $userId): Collection;

    public function getByPostId(int $postId): Collection;
}
