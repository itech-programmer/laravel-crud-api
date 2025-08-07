<?php

namespace App\Services\Comment;

use App\Contracts\Comment\CommentRepositoryInterface;
use App\Contracts\Comment\CommentServiceInterface;
use App\DTO\Comment\StoreCommentDTO;
use App\Models\Comment\Comment;
use Illuminate\Database\Eloquent\Collection;

class CommentService implements CommentServiceInterface
{
    public function __construct(
        private CommentRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(int $id): ?Comment
    {
        return $this->repository->find($id);
    }

    public function getByUserId(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    public function getByPostId(int $postId): Collection
    {
        return $this->repository->getByPostId($postId);
    }

    public function create(StoreCommentDTO $dto): Comment
    {
        return $this->repository->create([
            'user_id' => $dto->user_id,
            'post_id' => $dto->post_id,
            'body'    => $dto->body,
        ]);
    }

    public function update(int $id, StoreCommentDTO $dto): ?Comment
    {
        $comment = $this->repository->find($id);
        if (! $comment) return null;

        $this->repository->update($comment, [
            'user_id' => $dto->user_id,
            'post_id' => $dto->post_id,
            'body'    => $dto->body,
        ]);

        return $comment;
    }

    public function delete(int $id): bool
    {
        $comment = $this->repository->find($id);
        return $comment && $this->repository->delete($comment);
    }
}
