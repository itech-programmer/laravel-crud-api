<?php

namespace App\Repositories\Comment;

use App\Contracts\Comment\CommentRepositoryInterface;
use App\Models\Comment\Comment;
use Illuminate\Database\Eloquent\Collection;

class CommentRepository implements CommentRepositoryInterface
{
    public function all(): Collection
    {
        return Comment::all();
    }

    public function find(int $id): ?Comment
    {
        return Comment::query()->find($id);
    }

    public function create(array $data): Comment
    {
        return Comment::query()->create($data);
    }

    public function update(Comment $comment, array $data): bool
    {
        return $comment->update($data);
    }

    public function delete(Comment $comment): bool
    {
        return $comment->delete();
    }

    public function getByUserId(int $userId): Collection
    {
        return Comment::query()->where('user_id', $userId)->get();
    }

    public function getByPostId(int $postId): Collection
    {
        return Comment::query()->where('post_id', $postId)->get();
    }
}
