<?php

namespace Tests\Unit\Services\Comment;

use App\Contracts\Comment\CommentRepositoryInterface;
use App\DTO\Comment\StoreCommentDTO;
use App\Models\Comment\Comment;
use App\Services\Comment\CommentService;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\MockObject\MockObject;
use Tests\TestCase;

class CommentServiceTest extends TestCase
{
    protected CommentService $service;
    protected CommentRepositoryInterface|MockObject $repository;

    protected function setUp(): void
    {
        parent::setUp();

        $this->repository = $this->createMock(CommentRepositoryInterface::class);
        $this->service = new CommentService($this->repository);
    }

    public function test_get_all_returns_collection(): void
    {
        $comments = new Collection([new Comment()]);
        $this->repository
            ->method('all')
            ->willReturn($comments);

        $result = $this->service->getAll();

        $this->assertSame($comments, $result);
    }

    public function test_get_by_id_returns_comment(): void
    {
        $comment = new Comment();
        $this->repository
            ->method('find')
            ->with(1)
            ->willReturn($comment);

        $result = $this->service->getById(1);

        $this->assertSame($comment, $result);
    }

    public function test_get_by_id_returns_null(): void
    {
        $this->repository
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertNull($this->service->getById(999));
    }

    public function test_get_by_user_id_returns_collection(): void
    {
        $comments = new Collection([new Comment()]);
        $this->repository
            ->method('getByUserId')
            ->with(7)
            ->willReturn($comments);

        $this->assertSame($comments, $this->service->getByUserId(7));
    }

    public function test_get_by_post_id_returns_collection(): void
    {
        $comments = new Collection([new Comment()]);
        $this->repository
            ->method('getByPostId')
            ->with(8)
            ->willReturn($comments);

        $this->assertSame($comments, $this->service->getByPostId(8));
    }

    public function test_create_comment(): void
    {
        $dto = new StoreCommentDTO(user_id: 1, post_id: 2, body: 'Hello');
        $comment = new Comment(['user_id' => 1, 'post_id' => 2, 'body' => 'Hello']);

        $this->repository
            ->expects($this->once())
            ->method('create')
            ->with([
                'user_id' => 1,
                'post_id' => 2,
                'body' => 'Hello',
            ])
            ->willReturn($comment);

        $this->assertSame($comment, $this->service->create($dto));
    }

    public function test_update_comment(): void
    {
        $dto = new StoreCommentDTO(user_id: 1, post_id: 2, body: 'Updated');
        $comment = new Comment(['id' => 10]);

        $this->repository
            ->method('find')
            ->with(10)
            ->willReturn($comment);

        $this->repository
            ->expects($this->once())
            ->method('update')
            ->with($comment, [
                'user_id' => 1,
                'post_id' => 2,
                'body'    => 'Updated',
            ]);

        $result = $this->service->update(10, $dto);
        $this->assertSame($comment, $result);
    }

    public function test_update_comment_returns_null_when_not_found(): void
    {
        $dto = new StoreCommentDTO(user_id: 1, post_id: 2, body: 'Updated');

        $this->repository
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertNull($this->service->update(999, $dto));
    }

    public function test_delete_comment(): void
    {
        $comment = new Comment(['id' => 10]);

        $this->repository
            ->method('find')
            ->with(10)
            ->willReturn($comment);

        $this->repository
            ->method('delete')
            ->with($comment)
            ->willReturn(true);

        $this->assertTrue($this->service->delete(10));
    }

    public function test_delete_comment_returns_false_if_not_found(): void
    {
        $this->repository
            ->method('find')
            ->with(999)
            ->willReturn(null);

        $this->assertFalse($this->service->delete(999));
    }
}
