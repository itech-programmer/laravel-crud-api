<?php

namespace Tests\Unit\Services\User;

use App\Contracts\User\UserRepositoryInterface;
use App\DTO\User\StoreUserDTO;
use App\Models\User\User;
use App\Services\User\UserService;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Tests\TestCase;

class UserServiceTest extends TestCase
{
    protected UserRepositoryInterface $userRepository;
    protected UserService $service;

    protected function setUp(): void
    {
        parent::setUp();

        $this->userRepository = Mockery::mock(UserRepositoryInterface::class);
        $this->service = new UserService($this->userRepository);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function test_get_all_users_returns_collection(): void
    {
        $mockUsers = new Collection([
            new User(['name' => 'John']),
            new User(['name' => 'Alice']),
        ]);

        $this->userRepository
            ->shouldReceive('all')
            ->once()
            ->andReturn($mockUsers);

        $result = $this->service->getAllUsers();

        $this->assertInstanceOf(Collection::class, $result);
        $this->assertCount(2, $result);
    }

    public function test_get_user_by_id_returns_user(): void
    {
        $mockUser = new User(['id' => 1, 'name' => 'Test']);

        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($mockUser);

        $result = $this->service->getUserById(1);

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals('Test', $result->name);
    }

    public function test_get_user_by_id_returns_null_when_not_found(): void
    {
        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(999)
            ->andReturn(null);

        $result = $this->service->getUserById(999);

        $this->assertNull($result);
    }

    public function test_create_user_returns_created_user(): void
    {
        $dto = new StoreUserDTO(name: 'New User');
        $mockUser = new User(['name' => 'New User']);

        $this->userRepository
            ->shouldReceive('create')
            ->once()
            ->with(['name' => 'New User'])
            ->andReturn($mockUser);

        $result = $this->service->createUser($dto);

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals('New User', $result->name);
    }

    public function test_update_user_returns_updated_user(): void
    {
        $dto = new StoreUserDTO(name: 'Updated Name');
        $existingUser = new User(['id' => 1, 'name' => 'Old']);

        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($existingUser);

        $this->userRepository
            ->shouldReceive('update')
            ->once()
            ->with($existingUser, ['name' => 'Updated Name'])
            ->andReturn(true);

        $result = $this->service->updateUser(1, $dto);

        $this->assertInstanceOf(User::class, $result);
        $this->assertEquals('Old', $result->name); // В модели имя не изменяется автоматически
    }

    public function test_update_user_returns_null_when_user_not_found(): void
    {
        $dto = new StoreUserDTO(name: 'X');

        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(999)
            ->andReturn(null);

        $result = $this->service->updateUser(999, $dto);

        $this->assertNull($result);
    }

    public function test_delete_user_returns_true(): void
    {
        $user = new User(['id' => 1]);

        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(1)
            ->andReturn($user);

        $this->userRepository
            ->shouldReceive('delete')
            ->once()
            ->with($user)
            ->andReturn(true);

        $result = $this->service->deleteUser(1);

        $this->assertTrue($result);
    }

    public function test_delete_user_returns_false_if_not_found(): void
    {
        $this->userRepository
            ->shouldReceive('find')
            ->once()
            ->with(999)
            ->andReturn(null);

        $result = $this->service->deleteUser(999);

        $this->assertFalse($result);
    }
}
