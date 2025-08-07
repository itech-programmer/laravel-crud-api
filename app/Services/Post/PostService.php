<?php

namespace App\Services\Post;

use App\Contracts\Post\PostRepositoryInterface;
use App\Contracts\Post\PostServiceInterface;
use App\DTO\Post\StorePostDTO;
use App\Models\Post\Post;
use Illuminate\Database\Eloquent\Collection;

class PostService implements PostServiceInterface
{
    public function __construct(
        private PostRepositoryInterface $repository
    ) {}

    public function getAll(): Collection
    {
        return $this->repository->all();
    }

    public function getById(int $id): ?Post
    {
        return $this->repository->find($id);
    }

    public function getByUserId(int $userId): Collection
    {
        return $this->repository->getByUserId($userId);
    }

    public function create(StorePostDTO $dto): Post
    {
        return $this->repository->create([
            'user_id' => $dto->user_id,
            'body' => $dto->body,
        ]);
    }

    public function update(int $id, StorePostDTO $dto): ?Post
    {
        $post = $this->repository->find($id);
        if (! $post) return null;

        $this->repository->update($post, [
            'user_id' => $dto->user_id,
            'body' => $dto->body,
        ]);

        return $post;
    }

    public function delete(int $id): bool
    {
        $post = $this->repository->find($id);
        return $post && $this->repository->delete($post);
    }
}
