<?php

namespace Database\Factories\Comment;

use App\Models\Comment\Comment;
use App\Models\Post\Post;
use App\Models\User\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class CommentFactory extends Factory
{
    protected $model = Comment::class;

    public function definition(): array
    {
        return [
            'body' => $this->faker->sentence(),
        ];
    }

    public function withUserAndPost(): static
    {
        return $this->for(User::factory(), 'user')
            ->for(Post::factory()->withUser(), 'post');
    }
}
