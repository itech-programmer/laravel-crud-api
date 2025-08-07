<?php

namespace Tests\Unit\Services\Post;

use App\Contracts\Post\PostRepositoryInterface;
use App\DTO\Post\StorePostDTO;
use App\Models\Post\Post;
use App\Services\Post\PostService;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class PostServiceTest extends TestCase
{
    protected PostRepositoryInterface|MockObject $repository;
    protected PostService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = $this->createMock(PostRepositoryInterface::class);
        $this->service = new PostService($this->repository);
    }

    public function test_get_all_returns_collection(): void
    {
        $posts = new Collection([new Post(['body' => 'Test'])]);

        $this->repository
            ->expects($this->once())
            ->method('all')
            ->willReturn($posts);

        $this->assertEquals($posts, $this->service->getAll());
    }

    public function test_get_by_id_returns_post(): void
    {
        $post = new Post(['body' => 'Post body']);

        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($post);

        $this->assertEquals($post, $this->service->getById(1));
    }

    public function test_get_by_id_returns_null_when_not_found(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertNull($this->service->getById(999));
    }

    public function test_get_by_user_id_returns_posts(): void
    {
        $posts = new Collection([new Post(['user_id' => 5])]);

        $this->repository
            ->expects($this->once())
            ->method('getByUserId')
            ->with(5)
            ->willReturn($posts);

        $this->assertEquals($posts, $this->service->getByUserId(5));
    }

    public function test_create_returns_created_post(): void
    {
        $dto = new StorePostDTO(user_id: 1, body: 'New post');
        $post = new Post(['user_id' => 1, 'body' => 'New post']);

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with(['user_id' => 1, 'body' => 'New post'])
            ->willReturn($post);

        $this->assertEquals($post, $this->service->create($dto));
    }

    public function test_update_returns_updated_post(): void
    {
        $dto = new StorePostDTO(user_id: 1, body: 'Updated');
        $post = new Post(['user_id' => 1, 'body' => 'Old']);
        $post->id = 1;

        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($post);

        $this->repository
            ->expects($this->once())
            ->method('update')
            ->with($post, ['user_id' => 1, 'body' => 'Updated'])
            ->willReturn(true);

        $this->assertEquals($post, $this->service->update(1, $dto));
    }

    public function test_update_returns_null_when_not_found(): void
    {
        $dto = new StorePostDTO(user_id: 1, body: 'Updated');

        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertNull($this->service->update(999, $dto));
    }

    public function test_delete_returns_true(): void
    {
        $post = new Post(['user_id' => 1, 'body' => 'Some']);
        $post->id = 1;

        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(1)
            ->willReturn($post);

        $this->repository
            ->expects($this->once())
            ->method('delete')
            ->with($post)
            ->willReturn(true);

        $this->assertTrue($this->service->delete(1));
    }

    public function test_delete_returns_false_when_not_found(): void
    {
        $this->repository
            ->expects($this->once())
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertFalse($this->service->delete(999));
    }
}
