<?php

namespace Tests\Unit\Repositories\Post;

use App\Models\Post\Post;
use App\Models\User\User;
use App\Repositories\Post\PostRepository;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PostRepositoryTest extends TestCase
{
    use RefreshDatabase;

    protected PostRepository $repository;

    protected function setUp(): void
    {
        parent::setUp();
        $this->repository = new PostRepository();
    }

    public function test_all_returns_all_posts(): void
    {
        Post::factory()->count(3)->withUser()->create();
        $result = $this->repository->all();
        $this->assertCount(3, $result);
    }

    public function test_find_returns_post(): void
    {
        $post = Post::factory()->withUser()->create();
        $found = $this->repository->find($post->id);
        $this->assertEquals($post->id, $found?->id);
    }

    public function test_find_returns_null_if_not_found(): void
    {
        $found = $this->repository->find(999);
        $this->assertNull($found);
    }

    public function test_create_creates_post(): void
    {
        $data = Post::factory()->withUser()->make()->toArray();
        $post = $this->repository->create($data);
        $this->assertDatabaseHas('posts', ['id' => $post->id]);
    }

    public function test_update_updates_post(): void
    {
        $post = Post::factory()->withUser()->create();
        $result = $this->repository->update($post, ['body' => 'Updated body']);
        $this->assertTrue($result);
        $this->assertEquals('Updated body', $post->refresh()->body);
    }

    public function test_delete_deletes_post(): void
    {
        $post = Post::factory()->withUser()->create();
        $result = $this->repository->delete($post);
        $this->assertTrue($result);
        $this->assertDatabaseMissing('posts', ['id' => $post->id]);
    }

    public function test_get_by_user_id_returns_user_posts(): void
    {
        $user = User::factory()->create();
        Post::factory()->count(2)->create(['user_id' => $user->id]);
        Post::factory()->count(1)->withUser()->create();

        $result = $this->repository->getByUserId($user->id);
        $this->assertCount(2, $result);
        $this->assertEquals($user->id, $result->first()->user_id);
    }
}
