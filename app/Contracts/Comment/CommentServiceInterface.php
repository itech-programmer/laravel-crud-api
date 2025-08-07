<?php

namespace App\Contracts\Comment;

use App\DTO\Comment\StoreCommentDTO;
use App\Models\Comment\Comment;
use Illuminate\Database\Eloquent\Collection;

interface CommentServiceInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Comment;

    public function getByUserId(int $userId): Collection;

    public function getByPostId(int $postId): Collection;

    public function create(StoreCommentDTO $dto): Comment;

    public function update(int $id, StoreCommentDTO $dto): ?Comment;

    public function delete(int $id): bool;
}
