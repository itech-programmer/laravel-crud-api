<?php

namespace App\Services\User;

use App\Contracts\User\UserRepositoryInterface;
use App\Contracts\User\UserServiceInterface;
use App\DTO\User\StoreUserDTO;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Collection;

class UserService implements UserServiceInterface
{
    public function __construct(
        private UserRepositoryInterface $userRepository
    ) {}

    public function getAllUsers(): Collection
    {
        return $this->userRepository->all();
    }

    public function getUserById(int $id): ?User
    {
        return $this->userRepository->find($id);
    }

    public function createUser(StoreUserDTO $dto): User
    {
        return $this->userRepository->create([
            'name' => $dto->name,
        ]);
    }

    public function updateUser(int $id, StoreUserDTO $dto): ?User
    {
        $user = $this->userRepository->find($id);
        if (!$user) {
            return null;
        }

        $this->userRepository->update($user, ['name' => $dto->name]);

        return $user;
    }


    public function deleteUser(int $id): bool
    {
        $user = $this->userRepository->find($id);
        return $user && $this->userRepository->delete($user);
    }
}
