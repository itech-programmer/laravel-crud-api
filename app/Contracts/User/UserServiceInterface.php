<?php

namespace App\Contracts\User;

use App\DTO\User\StoreUserDTO;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Collection;

interface UserServiceInterface
{
    public function getAllUsers(): Collection;

    public function getUserById(int $id): ?User;

    public function createUser(StoreUserDTO $dto): User;

    public function updateUser(int $id, StoreUserDTO $dto): ?User;
    public function deleteUser(int $id): bool;
}
