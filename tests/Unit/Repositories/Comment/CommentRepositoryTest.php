<?php

namespace Tests\Unit\Repositories\Comment;

use App\Models\Comment\Comment;
use App\Models\Post\Post;
use App\Models\User\User;
use App\Repositories\Comment\CommentRepository;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CommentRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected CommentRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new CommentRepository();
    }

    public function test_all_returns_all_comments(): void
    {
        Comment::factory()->count(3)->withUserAndPost()->create();

        $result = $this->repository->all();

        $this->assertCount(3, $result);
        $this->assertInstanceOf(Collection::class, $result);
    }

    public function test_find_returns_comment(): void
    {
        $comment = Comment::factory()->withUserAndPost()->create();

        $result = $this->repository->find($comment->id);

        $this->assertNotNull($result);
        $this->assertEquals($comment->id, $result->id);
    }

    public function test_find_returns_null_if_not_found(): void
    {
        $result = $this->repository->find(999);
        $this->assertNull($result);
    }

    public function test_create_creates_comment(): void
    {
        $data = Comment::factory()->withUserAndPost()->make()->toArray();

        $comment = $this->repository->create($data);

        $this->assertDatabaseHas('comments', [
            'id' => $comment->id,
            'body' => $data['body'],
        ]);
    }

    public function test_update_updates_comment(): void
    {
        $comment = Comment::factory()->withUserAndPost()->create();
        $newBody = 'Updated comment';

        $this->repository->update($comment, ['body' => $newBody]);

        $this->assertDatabaseHas('comments', ['id' => $comment->id, 'body' => $newBody]);
    }

    public function test_delete_deletes_comment(): void
    {
        $comment = Comment::factory()->withUserAndPost()->create();

        $result = $this->repository->delete($comment);

        $this->assertTrue($result);
        $this->assertDatabaseMissing('comments', ['id' => $comment->id]);
    }

    public function test_get_by_user_id_returns_comments(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        Comment::factory()->count(2)->create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        $result = $this->repository->getByUserId($user->id);

        $this->assertCount(2, $result);
        $this->assertEquals($user->id, $result->first()->user_id);
    }

    public function test_get_by_post_id_returns_comments(): void
    {
        $user = User::factory()->create();
        $post = Post::factory()->create(['user_id' => $user->id]);

        Comment::factory()->count(2)->create([
            'user_id' => $user->id,
            'post_id' => $post->id,
        ]);

        $result = $this->repository->getByPostId($post->id);

        $this->assertCount(2, $result);
        $this->assertEquals($post->id, $result->first()->post_id);
    }
}
