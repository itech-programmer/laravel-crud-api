<?php

namespace App\Contracts\Post;

use App\DTO\Post\StorePostDTO;
use App\Models\Post\Post;
use Illuminate\Database\Eloquent\Collection;

interface PostServiceInterface
{
    public function getAll(): Collection;

    public function getById(int $id): ?Post;

    public function getByUserId(int $userId): Collection;

    public function create(StorePostDTO $dto): Post;

    public function update(int $id, StorePostDTO $dto): ?Post;

    public function delete(int $id): bool;
}
