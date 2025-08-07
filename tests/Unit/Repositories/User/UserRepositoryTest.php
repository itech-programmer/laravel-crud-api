<?php

namespace Tests\Unit\Repositories\User;

use App\Models\User\User;
use App\Repositories\User\UserRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected UserRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new UserRepository();
    }

    public function test_all_returns_all_users(): void
    {
        User::factory()->count(3)->create();

        $users = $this->repository->all();

        $this->assertCount(3, $users);
    }

    public function test_find_returns_user_by_id(): void
    {
        $user = User::factory()->create();

        $found = $this->repository->find($user->id);

        $this->assertNotNull($found);
        $this->assertEquals($user->id, $found->id);
    }

    public function test_find_returns_null_if_not_found(): void
    {
        $found = $this->repository->find(999);

        $this->assertNull($found);
    }

    public function test_create_creates_user(): void
    {
        $data = ['name' => 'Test User'];

        $user = $this->repository->create($data);

        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Test User']);
    }

    public function test_update_updates_user(): void
    {
        $user = User::factory()->create();
        $updated = $this->repository->update($user, ['name' => 'Updated']);

        $this->assertTrue($updated);
        $this->assertEquals('Updated', $user->fresh()->name);
    }

    public function test_delete_deletes_user(): void
    {
        $user = User::factory()->create();
        $deleted = $this->repository->delete($user);

        $this->assertTrue($deleted);
        $this->assertDatabaseMissing('users', ['id' => $user->id]);
    }
}
